<?php

class Rectangle extends Shape
{
    use HasRotation;

    public function __construct(
        string $color,
        int $x,
        int $y,
        private int $width,
        private int $height
    ) {
        parent::__construct($color, $x, $y);
    }

    public function setWidth(int $width): void
    {
        $this->width = $width;
    }

    public function setHeight(int $height): void
    {
        $this->height = $height;
    }

    public function draw(): string
    {
        $color = htmlspecialchars($this->color, ENT_QUOTES, 'UTF-8');

        return sprintf(
            '<div style="position: absolute; left: %dpx; top: %dpx; width: %dpx; height: %dpx; background-color: %s; transform: rotate(%ddeg); transform-origin: center;" aria-hidden="true"></div>',
            $this->x,
            $this->y,
            $this->width,
            $this->height,
            $color,
            $this->rotation
        );
    }
}
