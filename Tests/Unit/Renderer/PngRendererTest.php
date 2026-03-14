<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Tests\Unit\Renderer;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Wortfreunde\Placeholder\Renderer\PngRenderer;
use Wortfreunde\Placeholder\Request\PlaceholderRequest;

final class PngRendererTest extends TestCase
{
    private PngRenderer $renderer;

    protected function setUp(): void
    {
        if (!extension_loaded('gd')) {
            self::markTestSkipped('GD extension not available');
        }
        $this->renderer = new PngRenderer();
    }

    #[Test]
    public function rendersValidPng(): void
    {
        $request = new PlaceholderRequest(200, 100);
        $data = $this->renderer->render($request);

        self::assertStringStartsWith("\x89PNG", $data);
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
    public function rendersBackgroundColor(): void
    {
        $request = new PlaceholderRequest(100, 100, bg: 'ff0000');
        $data = $this->renderer->render($request);

        $image = imagecreatefromstring($data);
        $rgb = imagecolorat($image, 0, 0);
        $r = ($rgb >> 16) & 0xFF;
        self::assertSame(255, $r);
        imagedestroy($image);
    }

    #[Test]
    public function contentTypeIsPng(): void
    {
        self::assertSame('image/png', $this->renderer->getContentType());
    }
}
