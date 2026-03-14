<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Tests\Unit\Renderer;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Wortfreunde\Placeholder\Renderer\SvgRenderer;
use Wortfreunde\Placeholder\Request\PlaceholderRequest;

final class SvgRendererTest extends TestCase
{
    private SvgRenderer $renderer;

    protected function setUp(): void
    {
        $this->renderer = new SvgRenderer();
    }

    #[Test]
    public function rendersValidSvg(): void
    {
        $request = new PlaceholderRequest(600, 400);
        $svg = $this->renderer->render($request);

        self::assertStringStartsWith('<svg', $svg);
        self::assertStringContainsString('width="600"', $svg);
        self::assertStringContainsString('height="400"', $svg);
    }

    #[Test]
    public function rendersBackgroundColor(): void
    {
        $request = new PlaceholderRequest(600, 400, bg: '0066cc');
        $svg = $this->renderer->render($request);

        self::assertStringContainsString('#0066cc', $svg);
    }

    #[Test]
    public function rendersText(): void
    {
        $request = new PlaceholderRequest(600, 400);
        $svg = $this->renderer->render($request);

        self::assertStringContainsString('600x400', $svg);
    }

    #[Test]
    public function rendersCustomText(): void
    {
        $request = new PlaceholderRequest(600, 400, text: 'Hero Image');
        $svg = $this->renderer->render($request);

        self::assertStringContainsString('Hero Image', $svg);
    }

    #[Test]
    public function escapesHtmlInText(): void
    {
        $request = new PlaceholderRequest(600, 400, text: '<script>alert(1)</script>');
        $svg = $this->renderer->render($request);

        self::assertStringNotContainsString('<script>', $svg);
        self::assertStringContainsString('&lt;script&gt;', $svg);
    }

    #[Test]
    public function rendersTextColor(): void
    {
        $request = new PlaceholderRequest(600, 400, textColor: 'ff0000');
        $svg = $this->renderer->render($request);

        self::assertStringContainsString('#ff0000', $svg);
    }

    #[Test]
    public function contentTypeIsSvg(): void
    {
        self::assertSame('image/svg+xml', $this->renderer->getContentType());
    }
}
