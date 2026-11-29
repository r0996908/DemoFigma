<?php

require_once __DIR__ . '/classes/Figma/iShape.php';
require_once __DIR__ . '/classes/Figma/Shape.php';
require_once __DIR__ . '/classes/Figma/HasRotation.php';
require_once __DIR__ . '/classes/Figma/Rectangle.php';
require_once __DIR__ . '/classes/Figma/Circle.php';

$circle = new Circle('red', 20, 30, 100);
$rectangle = new Rectangle('blue', 250, 30, 120, 80);
$rectangle->setRotation(25);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Figma</title>
</head>
<body>
    <?= $circle->draw() ?>
    <?= $rectangle->draw() ?>
</body>
</html>