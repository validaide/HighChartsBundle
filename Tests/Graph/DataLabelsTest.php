<?php

namespace Tests\Validaide\HighChartsBundle\Graph;

use PHPUnit\Framework\TestCase;
use Validaide\HighChartsBundle\Graph\DataLabels;
use Validaide\HighChartsBundle\Graph\DataLabels\Style;

class DataLabelsTest extends TestCase
{
    public function test_to_array_with_style_emits_the_style_options(): void
    {
        $style = new Style();
        $style->setFontSize('0.7em');

        $dataLabels = new DataLabels();
        $dataLabels->setStyle($style);

        $this->assertSame(['fontSize' => '0.7em'], $dataLabels->toArray()['style']);
    }
}
