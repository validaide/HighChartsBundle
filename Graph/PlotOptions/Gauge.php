<?php

namespace Validaide\HighChartsBundle\Graph\PlotOptions;

use Validaide\HighChartsBundle\Graph\PlotOptions;
use Validaide\HighChartsBundle\Graph\PlotOptions\Gauge\Dial;
use Validaide\HighChartsBundle\Graph\PlotOptions\Gauge\Pivot;

class Gauge extends PlotOptions
{
    private ?Dial  $dial  = null;
    private ?Pivot $pivot = null;

    public function getDial(): ?Dial
    {
        return $this->dial;
    }

    public function setDial(?Dial $dial): void
    {
        $this->dial = $dial;
    }

    public function getPivot(): ?Pivot
    {
        return $this->pivot;
    }

    public function setPivot(?Pivot $pivot): void
    {
        $this->pivot = $pivot;
    }

    /**
     * @return array<string, mixed[]>
     */
    public function toArray(): array
    {
        $gaugePlotOptions = [];

        if ($this->dataLabels->isEnabled()) {
            $gaugePlotOptions['dataLabels'] = $this->dataLabels->toArray();
        }

        if (!is_null($this->dial)) {
            $gaugePlotOptions['dial'] = $this->dial->toArray();
        }

        if (!is_null($this->pivot)) {
            $gaugePlotOptions['pivot'] = $this->pivot->toArray();
        }

        return ['gauge' => $gaugePlotOptions];
    }
}
