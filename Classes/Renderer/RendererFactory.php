<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Renderer;

final class RendererFactory
{
    public static function create(string $format): RendererInterface
    {
        if ($format === 'svg') {
            return new SvgRenderer();
        }

        if (!extension_loaded('gd')) {
            return new SvgRenderer();
        }

        return match ($format) {
            'webp' => new WebpRenderer(),
            default => new PngRenderer(),
        };
    }
}
