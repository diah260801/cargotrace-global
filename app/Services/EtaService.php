<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Shipment;

/**
 * EtaService: Pure computational service (no direct DB dependencies)
 * for calculating estimated time of arrival, delay hours, and severity tier.
 */
class EtaService
{
    protected int $lowMaxHours;
    protected int $thresholdHours;

    public function __construct(?int $lowMaxHours = null, ?int $thresholdHours = null)
    {
        $this->lowMaxHours = $lowMaxHours ?? (int) config('cargotrace.delays.low_max_hours', 6);
        $this->thresholdHours = $thresholdHours ?? (int) config('cargotrace.delays.threshold_hours', 18);
    }

    /**
     * Calculate estimated arrival time:
     * ETA = expected_arrival + manual_shift_hours + sum(active exception delay_hours)
     */
    public function calculateEstimatedArrival(
        Carbon $expectedArrival,
        int $manualShiftHours = 0,
        int $activeExceptionDelayHours = 0
    ): Carbon {
        $totalShiftHours = $this->calculateTotalDelayHours($manualShiftHours, $activeExceptionDelayHours);
        return (clone $expectedArrival)->addHours($totalShiftHours);
    }

    /**
     * Calculate total delay hours
     */
    public function calculateTotalDelayHours(int $manualShiftHours = 0, int $activeExceptionDelayHours = 0): int
    {
        return max(0, $manualShiftHours + $activeExceptionDelayHours);
    }

    /**
     * Determine delay severity tier:
     * 0 -> 'ON_TIME'
     * <= low_max -> 'LOW'
     * <= threshold -> 'MEDIUM'
     * > threshold -> 'HIGH'
     */
    public function getDelaySeverity(int $delayHours, ?int $lowMax = null, ?int $threshold = null): string
    {
        $lowMax = $lowMax ?? $this->lowMaxHours;
        $threshold = $threshold ?? $this->thresholdHours;

        if ($delayHours <= 0) {
            return 'ON_TIME';
        }

        if ($delayHours <= $lowMax) {
            return 'LOW';
        }

        if ($delayHours <= $threshold) {
            return 'MEDIUM';
        }

        return 'HIGH';
    }

    /**
     * Full evaluation for an Eloquent Shipment model
     */
    public function evaluateShipment(Shipment $shipment): array
    {
        $activeExceptionDelay = (int) $shipment->exceptions()
            ->whereIn('status', ['OPEN', 'INVESTIGATING'])
            ->sum('delay_hours');

        $manualShift = (int) ($shipment->manual_shift_hours ?? 0);
        $totalDelayHours = $this->calculateTotalDelayHours($manualShift, $activeExceptionDelay);
        $expected = Carbon::parse($shipment->expected_arrival);
        $estimated = $this->calculateEstimatedArrival($expected, $manualShift, $activeExceptionDelay);
        $severity = $this->getDelaySeverity($totalDelayHours);

        return [
            'expected_arrival' => $expected->toIso8601String(),
            'estimated_arrival' => $estimated->toIso8601String(),
            'manual_shift_hours' => $manualShift,
            'active_exception_delay_hours' => $activeExceptionDelay,
            'total_delay_hours' => $totalDelayHours,
            'severity' => $severity,
            'is_delayed' => $totalDelayHours > 0,
            'scenario_threshold_hours' => $this->thresholdHours,
            'low_max_hours' => $this->lowMaxHours,
        ];
    }
}
