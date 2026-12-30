<?php

namespace Validaide\HighChartsBundle\Graph\PlotOptions\Gauge;

use Validaide\HighChartsBundle\ValueObject\Color;

class Pivot
{
    private ?Color $backgroundColor = null;
    private ?int   $borderWidth     = null;
    private ?int   $radius          = null;

    public function getBackgroundColor(): ?Color
    {
        return $this->backgroundColor;
    }

    public function setBackgroundColor(?Color $backgroundColor): void
    {
        $this->backgroundColor = $backgroundColor;
    }

    public function getBorderWidth(): ?int
    {
        return $this->borderWidth;
    }

    public function setBorderWidth(?int $borderWidth): void
    {
        $this->borderWidth = $borderWidth;
    }

    public function getRadius(): ?int
    {
        return $this->radius;
    }

    public function setRadius(?int $radius): void
    {
        $this->radius = $radius;
    }

    /**
     * @return array<string, int|string>
     */
    public function toArray(): array
    {
        $result = [];

        if (!is_null($this->backgroundColor)) {
            $result['backgroundColor'] = (string)$this->backgroundColor;
        }
        if (!is_null($this->borderWidth)) {
            $result['borderWidth'] = $this->borderWidth;
        }
        if (!is_null($this->radius)) {
            $result['radius'] = $this->radius;
        }

        return $result;
    }
}
