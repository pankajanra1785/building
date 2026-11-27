<?php
$src = @imagecreatefrompng(__DIR__ . '/../logo.png');
if (!$src) {
    copy(__DIR__ . '/../logo.png', __DIR__ . '/../assets/icons/favicon.png');
    echo "copied logo as favicon\n";
    exit;
}
$w = imagesx($src);
$h = imagesy($src);
$cropW = (int) ($h * 1.15);
$fav = imagecreatetruecolor(256, 256);
$white = imagecolorallocate($fav, 255, 255, 255);
imagefilledrectangle($fav, 0, 0, 256, 256, $white);
imagecopyresampled($fav, $src, 16, 36, 0, 0, 224, 184, min($cropW, $w), $h);
imagepng($fav, __DIR__ . '/../assets/icons/favicon.png');
imagepng($fav, __DIR__ . '/../assets/icons/apple-touch-icon.png');
echo "favicon generated\n";
