<?php

namespace Tests\Unit;

use App\Services\JarakService;
use PHPUnit\Framework\TestCase;

class JarakServiceTest extends TestCase
{
    public function test_same_coordinates_return_zero_distance(): void
    {
        $service = new JarakService;

        $jarak = $service->hitungHaversine(
            -6.3459038,
            106.6914715,
            -6.3459038,
            106.6914715
        );

        $this->assertSame(0.0, $jarak);
    }

    public function test_calculates_haversine_distance_within_tolerance(): void
    {
        $service = new JarakService;

        // Jarak acuan Monas (-6.175392, 106.827153) ke Bundaran HI (-6.194957, 106.823045) ≈ 2.2222 km
        $jarak = $service->hitungHaversine(
            -6.175392,
            106.827153,
            -6.194957,
            106.823045
        );

        $this->assertEqualsWithDelta(2.2222, $jarak, 0.001);
    }

    public function test_distance_is_symmetric_between_two_points(): void
    {
        $service = new JarakService;

        $ab = $service->hitungHaversine(-6.3459038, 106.6914715, -6.3021000, 106.6520000);
        $ba = $service->hitungHaversine(-6.3021000, 106.6520000, -6.3459038, 106.6914715);

        $this->assertEqualsWithDelta($ab, $ba, 1e-12);
    }
}
