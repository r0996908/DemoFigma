<?php

interface iShape
{
    public function draw(): string;

    public function setPosition(int $x, int $y): void;

    public function setColor(string $color): void;
}
