<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Renderer;

use Wortfreunde\Placeholder\Request\PlaceholderRequest;

final class SvgRenderer implements RendererInterface
{
    public function render(PlaceholderRequest $request): string
    {
        $escapedText = htmlspecialchars($request->text, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $fontSize = $this->calculateFontSize($request->width, $request->height, $request->text);

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 %d %d">'
            . '<rect width="100%%" height="100%%" fill="#%s"/>'
            . '<text x="50%%" y="50%%" dominant-baseline="central" text-anchor="middle"'
            . ' font-family="sans-serif" font-size="%d" fill="#%s">%s</text>'
            . '</svg>',
            $request->width,
            $request->height,
            $request->width,
            $request->height,
            $request->bg,
            $fontSize,
            $request->textColor,
            $escapedText,
        );
    }

    public function getContentType(): string
    {
        return 'image/svg+xml';
    }

    private function calculateFontSize(int $width, int $height, string $text): int
    {
        $maxWidth = (int) ($width * 0.8);
        $maxHeight = (int) ($height * 0.3);
        $charWidth = max(1, (int) ($maxWidth / max(1, mb_strlen($text))));
        $fontSize = (int) min($charWidth * 1.6, $maxHeight);

        return max(10, min($fontSize, 200));
    }
}
