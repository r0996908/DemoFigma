<?php

class Circle extends Shape
{
    public function __construct(string $color, int $x, int $y, private int $radius)
    {
        parent::__construct($color, $x, $y);
    }

    public function getRadius(): int
    {
        return $this->radius;
    }

    public function setRadius(int $radius): void
    {
        $this->radius = $radius;
    }

    public function draw(): string
    {
        $color = htmlspecialchars($this->color, ENT_QUOTES, 'UTF-8');
        $diameter = $this->radius * 2;

        return sprintf(
            '<div style="position: absolute; left: %dpx; top: %dpx; width: %dpx; height: %dpx; background-color: %s; border-radius: 50%%;" aria-hidden="true"></div>',
            $this->x,
            $this->y,
            $diameter,
            $diameter,
            $color
        );
    }
}
