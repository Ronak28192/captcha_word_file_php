<?php
session_start();

$captcha_text = rand(1000, 9999); // 4-digit captcha
$_SESSION['captcha'] = $captcha_text;

$width = 120;
$height = 40;

$image = imagecreate($width, $height);

$bg_color = imagecolorallocate($image, 255, 255, 255);
$text_color = imagecolorallocate($image, 100, 220, 50);
// $line_color = imagecolorallocate($image, 64, 64, 64);

// imageline($image, 0, 0, 120, 40, $line_color);
// imageline($image, 0, 40, 120, 0, $line_color);

imagestring($image, 5, 30, 10, $captcha_text, $text_color);

header("Content-type: image/png");
imagepng($image);
imagedestroy($image);
