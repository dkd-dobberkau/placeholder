<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Tests\Unit\Renderer;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Wortfreunde\Placeholder\Renderer\WebpRenderer;
use Wortfreunde\Placeholder\Request\PlaceholderRequest;

final class WebpRendererTest extends TestCase
{
    private WebpRenderer $renderer;

    protected function setUp(): void
    {
        if (!extension_loaded('gd')) {
            self::markTestSkipped('GD extension not available');
        }
        $this->renderer = new WebpRenderer();
    }

    #[Test]
    public function rendersValidImage(): void
    {
        $request = new PlaceholderRequest(200, 100);
        $data = $this->renderer->render($request);

        $isWebp = str_starts_with($data, 'RIFF') && str_contains(substr($data, 0, 12), 'WEBP');
        $isPng = str_starts_with($data, "\x89PNG");
        self::assertTrue($isWebp || $isPng, 'Output must be WebP or PNG fallback');
    }

    #[Test]
    public function rendersCorrectDimensions(): void
    {
        $request = new PlaceholderRequest(300, 150);
        $data = $this->renderer->render($request);

        $image = imagecreatefromstring($data);
        self::assertSame(300, imagesx($image));
        self::assertSame(150, imagesy($image));
        imagedestroy($image);
    }

    #[Test]
    public function contentTypeIsWebpOrPng(): void
    {
        $contentType = $this->renderer->getContentType();
        self::assertContains($contentType, ['image/webp', 'image/png']);
    }
}
