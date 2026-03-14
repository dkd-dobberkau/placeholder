<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Renderer;

use Wortfreunde\Placeholder\Request\PlaceholderRequest;

abstract class AbstractGdRenderer implements RendererInterface
{
    protected function createImage(PlaceholderRequest $request): \GdImage
    {
        $image = imagecreatetruecolor($request->width, $request->height);

        $bgColor = $this->hexToColor($image, $request->bg);
        imagefill($image, 0, 0, $bgColor);

        $textColor = $this->hexToColor($image, $request->textColor);
        $this->drawCenteredText($image, $request->text, $textColor, $request->width, $request->height);

        return $image;
    }

    protected function hexToColor(\GdImage $image, string $hex): int
    {
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        return imagecolorallocate($image, $r, $g, $b);
    }

    private function drawCenteredText(\GdImage $image, string $text, int $color, int $width, int $height): void
    {
        $fontSize = $this->calculateFontSize($width, $height, $text);
        $font = min(5, max(1, (int) ($fontSize / 8)));
        $charWidth = imagefontwidth($font);
        $charHeight = imagefontheight($font);
        $textWidth = $charWidth * strlen($text);
        $textHeight = $charHeight;

        $x = (int) (($width - $textWidth) / 2);
        $y = (int) (($height - $textHeight) / 2);

        imagestring($image, $font, $x, $y, $text, $color);
    }

    private function calculateFontSize(int $width, int $height, string $text): int
    {
        $maxWidth = (int) ($width * 0.8);
        $maxHeight = (int) ($height * 0.3);
        $charWidth = max(1, (int) ($maxWidth / max(1, strlen($text))));

        return (int) min($charWidth * 1.6, $maxHeight);
    }
}
