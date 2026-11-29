<?php

abstract class Shape implements iShape
{
    protected string $color;
    protected int $x;
    protected int $y;

    public function __construct(string $color, int $x, int $y)
    {
        $this->color = $color;
        $this->x = $x;
        $this->y = $y;
    }

    public function draw(): string
    {
        $color = htmlspecialchars($this->color, ENT_QUOTES, 'UTF-8');

        return sprintf(
            '<div style="position: absolute; left: %dpx; top: %dpx; width: 50px; height: 50px; background-color: %s;" aria-hidden="true"></div>',
            $this->x,
            $this->y,
            $color
        );
    }

    public function setPosition(int $x, int $y): void
    {
        $this->x = $x;
        $this->y = $y;
    }

    public function setColor(string $color): void
    {
        $this->color = $color;
    }
}
