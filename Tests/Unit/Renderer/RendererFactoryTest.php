<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Tests\Unit\Renderer;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Wortfreunde\Placeholder\Renderer\PngRenderer;
use Wortfreunde\Placeholder\Renderer\RendererFactory;
use Wortfreunde\Placeholder\Renderer\SvgRenderer;
use Wortfreunde\Placeholder\Renderer\WebpRenderer;

final class RendererFactoryTest extends TestCase
{
    #[Test]
    public function returnsSvgRendererForSvgFormat(): void
    {
        $renderer = RendererFactory::create('svg');
        self::assertInstanceOf(SvgRenderer::class, $renderer);
    }

    #[Test]
    public function returnsPngRendererForPngFormat(): void
    {
        if (!extension_loaded('gd')) {
            self::markTestSkipped('GD extension not available');
        }
        $renderer = RendererFactory::create('png');
        self::assertInstanceOf(PngRenderer::class, $renderer);
    }

    #[Test]
    public function returnsWebpRendererForWebpFormat(): void
    {
        if (!extension_loaded('gd')) {
            self::markTestSkipped('GD extension not available');
        }
        $renderer = RendererFactory::create('webp');
        self::assertInstanceOf(WebpRenderer::class, $renderer);
    }

    #[Test]
    public function defaultsToPngForUnknownFormat(): void
    {
        if (!extension_loaded('gd')) {
            self::markTestSkipped('GD extension not available');
        }
        $renderer = RendererFactory::create('bmp');
        self::assertInstanceOf(PngRenderer::class, $renderer);
    }
}
