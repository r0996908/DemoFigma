<?php

require_once __DIR__ . '/classes/Figma/iShape.php';
require_once __DIR__ . '/classes/Figma/Shape.php';
require_once __DIR__ . '/classes/Figma/HasRotation.php';
require_once __DIR__ . '/classes/Figma/Rectangle.php';

$shape = new Rectangle('red', 20, 30, 120, 80);
$shape->setWidth(120);
$shape->setHeight(80);
$shape->setRotation(25);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Figma</title>
</head>
<body>
    <?= $shape->draw() ?>
</body>
</html>