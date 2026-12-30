<?php

namespace Tests\Validaide\HighChartsBundle\Graph\PlotOptions;

use PHPUnit\Framework\TestCase;
use Validaide\HighChartsBundle\Graph\PlotOptions\Gauge;
use Validaide\HighChartsBundle\Graph\PlotOptions\Gauge\Dial;
use Validaide\HighChartsBundle\Graph\PlotOptions\Gauge\Pivot;
use Validaide\HighChartsBundle\ValueObject\Color;

class GaugeTest extends TestCase
{
    public function test_to_array_with_defaults(): void
    {
        $this->assertSame(['gauge' => []], (new Gauge())->toArray());
    }

    public function test_to_array_with_dial_pivot_and_data_labels(): void
    {
        $dial = new Dial();
        $dial->setBaseLength('70%');
        $dial->setBaseWidth(3);
        $dial->setBorderRadius(0);
        $dial->setRadius('80%');
        $dial->setRearLength('10%');
        $dial->setTopWidth(1);

        $pivot = new Pivot();
        $pivot->setBackgroundColor(new Color('#000000'));
        $pivot->setBorderWidth(0);
        $pivot->setRadius(5);

        $gauge = new Gauge();
        $gauge->setDial($dial);
        $gauge->setPivot($pivot);
        $gauge->getDataLabels()->setEnabled(true);
        $gauge->getDataLabels()->setY(15);

        $this->assertSame([
            'gauge' => [
                'dataLabels' => ['enabled' => true, 'y' => 15],
                'dial'       => ['baseLength' => '70%', 'baseWidth' => 3, 'borderRadius' => 0, 'radius' => '80%', 'rearLength' => '10%', 'topWidth' => 1],
                'pivot'      => ['backgroundColor' => '#000000', 'borderWidth' => 0, 'radius' => 5],
            ],
        ], $gauge->toArray());
    }

    public function test_to_array_leaves_out_disabled_data_labels(): void
    {
        $gauge = new Gauge();
        $gauge->getDataLabels()->setY(15);

        $this->assertSame(['gauge' => []], $gauge->toArray());
    }
}
