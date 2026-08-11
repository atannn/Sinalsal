<?php

namespace App\Services\Consultant;

use App\Models\ConsultantEngineParam;
use App\Models\Consultation;
use App\Models\ConsultationProductVariant;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ConsultantRecommendationService
{
    public function createConsultation(User $user, array $payload): Consultation
    {
        $params = $this->loadActiveParams();
        $requirements = $this->calculateRequirements($payload, $params);
        $recommendations = $this->buildRecommendations($payload, $requirements, $params);

        return DB::transaction(function () use ($user, $payload, $requirements, $recommendations) {
            $consultation = Consultation::create([
                'user_id' => $user->id,
                'consultation_code' => 'CONS-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'installation_type' => $payload['installation_type'],
                'status' => empty($recommendations) ? 'calculated' : 'recommended',
                'placement_type' => $payload['placement_type'] ?? null,
                'available_area_m2' => $payload['available_area_m2'] ?? null,
                'pln_power_va' => $payload['pln_power_va'] ?? null,
                'monthly_bill_rp' => $payload['monthly_bill_rp'] ?? null,
                'target_savings_percent' => $payload['target_savings_percent'] ?? null,
                'total_daily_energy_wh' => $requirements['total_daily_energy_wh'],
                'required_kwp' => $requirements['required_kwp'],
                'required_inverter_kw' => $requirements['required_inverter_kw'],
                'required_battery_ah' => $requirements['required_battery_ah'],
                'required_area_m2' => $requirements['required_area_m2'],
            ]);

            foreach ($payload['items'] ?? [] as $item) {
                $dailyEnergy = (float) $item['quantity'] * (float) $item['power_watt'] * (float) $item['usage_hour_per_day'];

                $consultation->items()->create([
                    'device_name' => $item['device_name'],
                    'quantity' => $item['quantity'],
                    'power_watt' => $item['power_watt'],
                    'usage_hour_per_day' => $item['usage_hour_per_day'],
                    'daily_energy_wh' => $dailyEnergy,
                ]);
            }

            foreach ($recommendations as $index => $row) {
                ConsultationProductVariant::create([
                    'consultation_id' => $consultation->id,
                    'product_variant_id' => $row['variant']->id,
                    'product_name_snapshot' => $row['variant']->product->name,
                    'variant_info_snapshot' => trim(($row['variant']->voltage ?? '') . ' / ' . ($row['variant']->wattage ?? ''), ' /'),
                    'installation_type_snapshot' => $row['variant']->installation_type,
                    'nominal_kwp_snapshot' => $row['variant']->nominal_kwp,
                    'inverter_kw_snapshot' => $row['variant']->inverter_kw,
                    'battery_ah_snapshot' => $row['variant']->battery_ah,
                    'roof_area_m2_snapshot' => $row['variant']->roof_area_m2,
                    'price_snapshot' => $row['variant']->price,
                    'estimated_savings_percent' => $row['estimated_savings_percent'],
                    'score_total' => $row['score_total'],
                    'score_kwp' => $row['score_kwp'],
                    'score_inverter' => $row['score_inverter'],
                    'score_battery' => $row['score_battery'],
                    'score_area' => $row['score_area'],
                    'score_savings' => $row['score_savings'],
                    'rank_order' => $index + 1,
                    'is_selected' => $index === 0,
                ]);
            }

            return $consultation->load([
                'items',
                'recommendations.productVariant.product.images',
            ]);
        });
    }

    public function loadActiveParams(): array
    {
        return ConsultantEngineParam::query()
            ->where('is_active', true)
            ->pluck('value_decimal', 'code')
            ->map(fn($value) => (float) $value)
            ->all();
    }

    public function calculateRequirements(array $payload, array $params): array
    {
        $psh = $params['PSH'] ?? 4.2;
        $roofAreaPerKwp = $params['ROOF_AREA_PER_KWP'] ?? 9.1;

        if ($payload['installation_type'] === 'on_grid') {
            $tariff = max($params['PLN_TARIFF'] ?? 1700, 1);
            $regulationFactor = $params['REGULATION_FACTOR'] ?? 1.0;
            $monthlyBill = (float) ($payload['monthly_bill_rp'] ?? 0);
            $targetSavings = (float) ($payload['target_savings_percent'] ?? 0);
            $plnPowerVa = (float) ($payload['pln_power_va'] ?? 0);

            $monthlyUsageKwh = $monthlyBill / $tariff;
            $targetMonthlyOffsetKwh = $monthlyUsageKwh * ($targetSavings / 100);
            $maxByRegulationKwp = ($plnPowerVa / 1000) * $regulationFactor;
            $rawRequiredKwp = $targetMonthlyOffsetKwh / max($psh * 30, 0.0001);
            $requiredKwp = min($rawRequiredKwp, $maxByRegulationKwp > 0 ? $maxByRegulationKwp : $rawRequiredKwp);
            $requiredKwp = round(max($requiredKwp, 0.1), 3);

            return [
                'total_daily_energy_wh' => round(($targetMonthlyOffsetKwh / 30) * 1000, 2),
                'required_kwp' => $requiredKwp,
                'required_inverter_kw' => round(max($requiredKwp, 0.5), 3),
                'required_battery_ah' => null,
                'required_area_m2' => round($requiredKwp * $roofAreaPerKwp, 2),
            ];
        }

        $efficiency = max($params['SYSTEM_EFFICIENCY'] ?? 0.7, 0.1);
        $dod = max($params['DOD'] ?? 0.65, 0.1);
        $autonomyDays = max($params['AUTONOMY_DAYS'] ?? 3, 1);
        $systemVoltage = max($params['SYSTEM_VOLTAGE'] ?? 12, 1);

        $totalDailyEnergyWh = 0.0;
        $connectedLoadWatt = 0.0;

        foreach ($payload['items'] ?? [] as $item) {
            $quantity = (float) $item['quantity'];
            $power = (float) $item['power_watt'];
            $hours = (float) $item['usage_hour_per_day'];

            $totalDailyEnergyWh += $quantity * $power * $hours;
            $connectedLoadWatt += $quantity * $power;
        }

        $requiredKwp = ($totalDailyEnergyWh / 1000) / max($psh * $efficiency, 0.0001);
        $requiredInverterKw = ($connectedLoadWatt * 1.15) / 1000;
        $requiredBatteryAh = ($totalDailyEnergyWh * $autonomyDays) / max($systemVoltage * $dod, 0.0001);

        return [
            'total_daily_energy_wh' => round($totalDailyEnergyWh, 2),
            'required_kwp' => round(max($requiredKwp, 0.1), 3),
            'required_inverter_kw' => round(max($requiredInverterKw, 0.5), 3),
            'required_battery_ah' => round(max($requiredBatteryAh, 1), 2),
            'required_area_m2' => round(max($requiredKwp, 0.1) * $roofAreaPerKwp, 2),
        ];
    }

    public function buildRecommendations(array $payload, array $requirements, array $params): array
    {
        $variants = ProductVariant::query()
            ->with(['product.images'])
            ->where('installation_type', $payload['installation_type'])
            ->where('is_consultant_ready', true)
            ->whereHas('product', function ($query) {
                $query->where('product_type', 'paket')
                    ->where('status', 'active');
            })
            ->get();

        $ranked = [];

        foreach ($variants as $variant) {
            $scoreKwp = $this->scoreClosest((float) $requirements['required_kwp'], (float) ($variant->nominal_kwp ?? 0));
            $scoreInverter = $this->scoreClosest((float) $requirements['required_inverter_kw'], (float) ($variant->inverter_kw ?? 0));

            $scoreBattery = null;
            if ($payload['installation_type'] === 'off_grid') {
                $scoreBattery = $this->scoreClosest((float) ($requirements['required_battery_ah'] ?? 0), (float) ($variant->battery_ah ?? 0));
            }

            $scoreArea = $this->scoreArea((float) ($payload['available_area_m2'] ?? 0), (float) ($variant->roof_area_m2 ?? 0), (float) ($requirements['required_area_m2'] ?? 0));
            $estimatedSavingsPercent = null;
            $scoreSavings = null;

            if ($payload['installation_type'] === 'on_grid') {
                $estimatedSavingsPercent = $this->estimateSavingsPercent(
                    (float) ($variant->nominal_kwp ?? 0),
                    (float) ($payload['monthly_bill_rp'] ?? 0),
                    $params
                );
                $scoreSavings = $this->scoreClosest((float) ($payload['target_savings_percent'] ?? 0), (float) $estimatedSavingsPercent);
                $scoreTotal = (
                    ($scoreKwp * 0.40) +
                    ($scoreInverter * 0.20) +
                    ($scoreArea * 0.20) +
                    (($scoreSavings ?? 0) * 0.20)
                );
            } else {
                $scoreTotal = (
                    ($scoreKwp * 0.35) +
                    ($scoreInverter * 0.25) +
                    (($scoreBattery ?? 0) * 0.25) +
                    ($scoreArea * 0.15)
                );
            }

            $ranked[] = [
                'variant' => $variant,
                'estimated_savings_percent' => $estimatedSavingsPercent,
                'score_total' => round($scoreTotal, 2),
                'score_kwp' => round($scoreKwp, 2),
                'score_inverter' => round($scoreInverter, 2),
                'score_battery' => $scoreBattery !== null ? round($scoreBattery, 2) : null,
                'score_area' => round($scoreArea, 2),
                'score_savings' => $scoreSavings !== null ? round($scoreSavings, 2) : null,
            ];
        }

        usort($ranked, function ($a, $b) {
            return [$b['score_total'], $a['variant']->price] <=> [$a['score_total'], $b['variant']->price];
        });

        return array_values($ranked);
    }

    private function estimateSavingsPercent(float $nominalKwp, float $monthlyBill, array $params): float
    {
        if ($nominalKwp <= 0 || $monthlyBill <= 0) {
            return 0;
        }

        $psh = $params['PSH'] ?? 4.2;
        $tariff = $params['PLN_TARIFF'] ?? 1700;
        $monthlyOffsetValue = $nominalKwp * $psh * 30 * $tariff;

        return round(min(($monthlyOffsetValue / $monthlyBill) * 100, 100), 2);
    }

    private function scoreClosest(float $required, float $candidate): float
    {
        if ($required <= 0 || $candidate <= 0) {
            return 0;
        }

        if ($candidate >= $required) {
            $gapPercent = (($candidate - $required) / $required) * 100;
            return max(0, 100 - min($gapPercent, 100));
        }

        $gapPercent = (($required - $candidate) / $required) * 100;

        return max(0, 100 - min($gapPercent * 1.25, 100));
    }

    private function scoreArea(float $availableArea, float $candidateArea, float $requiredArea): float
    {
        if ($candidateArea <= 0) {
            return 0;
        }

        if ($availableArea > 0) {
            if ($candidateArea <= $availableArea) {
                return 100;
            }

            $overflowPercent = (($candidateArea - $availableArea) / $availableArea) * 100;

            return max(0, 100 - min($overflowPercent * 1.5, 100));
        }

        return $this->scoreClosest(max($requiredArea, 0.1), $candidateArea);
    }
}
