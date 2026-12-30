<?php

namespace Tests\Validaide\HighChartsBundle\Graph;

use PHPUnit\Framework\TestCase;
use Validaide\HighChartsBundle\Graph\Pane;

class PaneTest extends TestCase
{
    /*****************************************************************************/
    /* Tests
    /*****************************************************************************/

    //------------------------------------------------------------------------------
    // toArray
    //------------------------------------------------------------------------------

    public function test_to_array_with_defaults()
    {
        $pane     = new Pane();
        $paneData = $pane->toArray();
        $this->assertIsArray($paneData);
    }

    public function test_to_array_with_thickness(): void
    {
        $pane            = new Pane();
        $pane->thickness = 10;

        $this->assertSame(10, $pane->toArray()['thickness']);
    }

    public function test_to_array_with_border_radius(): void
    {
        $pane               = new Pane();
        $pane->borderRadius = 0;

        $this->assertSame(0, $pane->toArray()['borderRadius']);
    }
}