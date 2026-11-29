<?php

trait HasRotation
{
    protected int $rotation = 0;

    public function setRotation(int $degrees): void
    {
        $this->rotation = $degrees;
    }
}
