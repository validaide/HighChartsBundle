<?php

namespace Tests\Validaide\HighChartsBundle\Graph;

use PHPUnit\Framework\TestCase;
use Validaide\HighChartsBundle\Graph\DateTimeLabelFormats;

class DateTimeLabelFormatsTest extends TestCase
{
    public function test_to_array_with_defaults(): void
    {
        $this->assertSame([], (new DateTimeLabelFormats())->toArray());
    }

    public function test_to_array_with_day_only_keeps_the_string_format(): void
    {
        $formats = new DateTimeLabelFormats();
        $formats->setDay('Day %d - %H:%M');

        $this->assertSame(['day' => 'Day %d - %H:%M'], $formats->toArray());
    }

    public function test_to_array_with_day_boundary_emits_main_and_boundary(): void
    {
        $formats = new DateTimeLabelFormats();
        $formats->setDay('Day %d - %H:%M');
        $formats->setDayBoundary('Day %d');

        $this->assertSame(['day' => ['main' => 'Day %d - %H:%M', 'boundary' => 'Day %d']], $formats->toArray());
    }

    public function test_to_array_with_day_boundary_only_emits_the_boundary(): void
    {
        $formats = new DateTimeLabelFormats();
        $formats->setDayBoundary('Day %d');

        $this->assertSame(['day' => ['boundary' => 'Day %d']], $formats->toArray());
    }
}
