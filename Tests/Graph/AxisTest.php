<?php

namespace Tests\Validaide\HighChartsBundle\Graph;

use PHPUnit\Framework\TestCase;
use Validaide\HighChartsBundle\Graph\Axis;

class AxisTest extends TestCase
{
    public function test_to_array_with_defaults_has_no_minor_tick_or_offset_options(): void
    {
        $axisData = (new Axis())->toArray();

        $this->assertArrayNotHasKey('minorTickLength', $axisData);
        $this->assertArrayNotHasKey('minorTicksPerMajor', $axisData);
        $this->assertArrayNotHasKey('offset', $axisData);
    }

    public function test_to_array_with_minor_tick_and_offset_options(): void
    {
        $axis = new Axis();
        $axis->setMinorTickLength(10);
        $axis->setMinorTicksPerMajor(5);
        $axis->setOffset(0);

        $axisData = $axis->toArray();

        $this->assertSame(10, $axisData['minorTickLength']);
        $this->assertSame(5, $axisData['minorTicksPerMajor']);
        $this->assertSame(0, $axisData['offset']);
    }
}
