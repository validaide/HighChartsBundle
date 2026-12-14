<?php

namespace Validaide\HighChartsBundle\Graph\PlotOptions\Gauge;

class Dial
{
    private ?string $baseLength   = null;
    private ?int    $baseWidth    = null;
    private ?int    $borderRadius = null;
    private ?string $radius       = null;
    private ?string $rearLength   = null;
    private ?int    $topWidth     = null;

    public function getBaseLength(): ?string
    {
        return $this->baseLength;
    }

    public function setBaseLength(?string $baseLength): void
    {
        $this->baseLength = $baseLength;
    }

    public function getBaseWidth(): ?int
    {
        return $this->baseWidth;
    }

    public function setBaseWidth(?int $baseWidth): void
    {
        $this->baseWidth = $baseWidth;
    }

    public function getBorderRadius(): ?int
    {
        return $this->borderRadius;
    }

    public function setBorderRadius(?int $borderRadius): void
    {
        $this->borderRadius = $borderRadius;
    }

    public function getRadius(): ?string
    {
        return $this->radius;
    }

    public function setRadius(?string $radius): void
    {
        $this->radius = $radius;
    }

    public function getRearLength(): ?string
    {
        return $this->rearLength;
    }

    public function setRearLength(?string $rearLength): void
    {
        $this->rearLength = $rearLength;
    }

    public function getTopWidth(): ?int
    {
        return $this->topWidth;
    }

    public function setTopWidth(?int $topWidth): void
    {
        $this->topWidth = $topWidth;
    }

    /**
     * @return array<string, int|string>
     */
    public function toArray(): array
    {
        $result = [];

        if (!is_null($this->baseLength)) {
            $result['baseLength'] = $this->baseLength;
        }
        if (!is_null($this->baseWidth)) {
            $result['baseWidth'] = $this->baseWidth;
        }
        if (!is_null($this->borderRadius)) {
            $result['borderRadius'] = $this->borderRadius;
        }
        if (!is_null($this->radius)) {
            $result['radius'] = $this->radius;
        }
        if (!is_null($this->rearLength)) {
            $result['rearLength'] = $this->rearLength;
        }
        if (!is_null($this->topWidth)) {
            $result['topWidth'] = $this->topWidth;
        }

        return $result;
    }
}
