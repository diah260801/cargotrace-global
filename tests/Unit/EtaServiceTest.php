<?php

namespace Tests\Unit;

use App\Services\EtaService;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class EtaServiceTest extends TestCase
{
    protected EtaService $etaService;

    protected function setUp(): void
    {
        parent::setUp();
        // Skenario Kelompok B: low_max = 6, threshold = 18
        $this->etaService = new EtaService(lowMaxHours: 6, thresholdHours: 18);
    }

    public function test_zero_delay_returns_on_time(): void
    {
        $severity = $this->etaService->getDelaySeverity(0);
        $this->assertEquals('ON_TIME', $severity);

        // Negative delay also treated as on time
        $this->assertEquals('ON_TIME', $this->etaService->getDelaySeverity(-3));
    }

    public function test_low_max_boundary_exactly_six_hours_returns_low(): void
    {
        // <= 6 is LOW
        $this->assertEquals('LOW', $this->etaService->getDelaySeverity(1));
        $this->assertEquals('LOW', $this->etaService->getDelaySeverity(6));
    }

    public function test_threshold_boundary_exactly_eighteen_hours_returns_medium(): void
    {
        // 7 to 18 is MEDIUM
        $this->assertEquals('MEDIUM', $this->etaService->getDelaySeverity(7));
        $this->assertEquals('MEDIUM', $this->etaService->getDelaySeverity(18));
    }

    public function test_exceeding_threshold_nineteen_hours_returns_high(): void
    {
        // > 18 is HIGH
        $this->assertEquals('HIGH', $this->etaService->getDelaySeverity(19));
        $this->assertEquals('HIGH', $this->etaService->getDelaySeverity(48));
    }

    public function test_calculates_estimated_arrival_correctly(): void
    {
        $expected = Carbon::parse('2026-12-01 10:00:00');
        $manualShift = 4;
        $exceptionDelay = 8; // Total delay = 12

        $estimated = $this->etaService->calculateEstimatedArrival($expected, $manualShift, $exceptionDelay);

        $this->assertEquals('2026-12-01 22:00:00', $estimated->toDateTimeString());
    }
}
