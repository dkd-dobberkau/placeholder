<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Tests\Unit\Request;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Wortfreunde\Placeholder\Request\PlaceholderRequest;

final class PlaceholderRequestTest extends TestCase
{
    #[Test]
    public function constructsWithValidDefaults(): void
    {
        $request = new PlaceholderRequest(600, 400);

        self::assertSame(600, $request->width);
        self::assertSame(400, $request->height);
        self::assertSame('cccccc', $request->bg);
        self::assertSame('333333', $request->textColor);
        self::assertSame('600x400', $request->text);
        self::assertSame('png', $request->format);
    }

    #[Test]
    public function constructsWithAllCustomValues(): void
    {
        $request = new PlaceholderRequest(
            width: 800,
            height: 600,
            bg: '0066cc',
            textColor: 'ffffff',
            text: 'Hero Image',
            format: 'svg',
        );

        self::assertSame(800, $request->width);
        self::assertSame(600, $request->height);
        self::assertSame('0066cc', $request->bg);
        self::assertSame('ffffff', $request->textColor);
        self::assertSame('Hero Image', $request->text);
        self::assertSame('svg', $request->format);
    }

    #[Test]
    public function throwsOnWidthTooLow(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new PlaceholderRequest(0, 400);
    }

    #[Test]
    public function throwsOnWidthTooHigh(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new PlaceholderRequest(3001, 400);
    }

    #[Test]
    public function throwsOnHeightTooLow(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new PlaceholderRequest(600, 0);
    }

    #[Test]
    public function throwsOnHeightTooHigh(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new PlaceholderRequest(600, 3001);
    }

    #[Test]
    public function acceptsBoundaryDimensions(): void
    {
        $min = new PlaceholderRequest(1, 1);
        self::assertSame(1, $min->width);
        self::assertSame(1, $min->height);

        $max = new PlaceholderRequest(3000, 3000);
        self::assertSame(3000, $max->width);
        self::assertSame(3000, $max->height);
    }

    #[Test]
    public function fallsBackOnInvalidBgColor(): void
    {
        $request = new PlaceholderRequest(600, 400, bg: 'xyz');
        self::assertSame('cccccc', $request->bg);
    }

    #[Test]
    public function fallsBackOnInvalidTextColor(): void
    {
        $request = new PlaceholderRequest(600, 400, textColor: 'nope');
        self::assertSame('333333', $request->textColor);
    }

    #[Test]
    public function accepts3DigitHexColors(): void
    {
        $request = new PlaceholderRequest(600, 400, bg: 'abc', textColor: 'f0f');
        self::assertSame('abc', $request->bg);
        self::assertSame('f0f', $request->textColor);
    }

    #[Test]
    public function accepts6DigitHexColors(): void
    {
        $request = new PlaceholderRequest(600, 400, bg: 'aabbcc', textColor: 'ff00ff');
        self::assertSame('aabbcc', $request->bg);
        self::assertSame('ff00ff', $request->textColor);
    }

    #[Test]
    public function truncatesTextAt100Characters(): void
    {
        $longText = str_repeat('a', 150);
        $request = new PlaceholderRequest(600, 400, text: $longText);
        self::assertSame(100, strlen($request->text));
    }

    #[Test]
    public function stripsControlCharactersFromText(): void
    {
        $request = new PlaceholderRequest(600, 400, text: "Hello\x00\x01World");
        self::assertSame('HelloWorld', $request->text);
    }

    #[Test]
    public function defaultsInvalidFormatToPng(): void
    {
        $request = new PlaceholderRequest(600, 400, format: 'gif');
        self::assertSame('png', $request->format);
    }

    #[Test]
    #[DataProvider('validFormatsProvider')]
    public function acceptsValidFormats(string $format): void
    {
        $request = new PlaceholderRequest(600, 400, format: $format);
        self::assertSame($format, $request->format);
    }

    public static function validFormatsProvider(): array
    {
        return [
            'png' => ['png'],
            'svg' => ['svg'],
            'webp' => ['webp'],
        ];
    }
}
