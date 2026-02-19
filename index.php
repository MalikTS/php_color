<?php

$img = imagecreate(400, 200);

// цвета
$yellow = imagecolorallocate($img,255, 255,0);
$blue = imagecolorallocate($img,0, 0,255);
$red = imagecolorallocate($img,255, 0,0);



// фон
imagefill($img,0,0, $yellow);



// рисуем солнце
imagefilledellipse($img,100,100,80,80, $blue);
// текст
// Верхний левый
imagestring($img, 5, 0, 0, "Hello MAnkiev", $red);
// Верхний правый
imagestring($img, 5, 283, 0, "Hello MAnkiev", $red);
// Нижний левый
imagestring($img, 5, 0, 185, "Hello MAnkiev", $red);
// Нижний правый
imagestring($img, 5, 283, 185, "Hello MAnkiev", $red);
// сохраняем файл
$filename = "test.png";
imagepng($img,$filename);

echo "Imeges create: '$filename'";
?>
