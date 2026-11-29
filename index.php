<?php

require_once __DIR__ . '/classes/Figma/iShape.php';
require_once __DIR__ . '/classes/Figma/Shape.php';
require_once __DIR__ . '/classes/Figma/Circle.php';

$shape = new Circle('red', 20, 30, 100);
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