<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Tests\Unit\Request;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\UriInterface;
use Wortfreunde\Placeholder\Request\PlaceholderRequest;
use Wortfreunde\Placeholder\Request\RequestParser;

final class RequestParserTest extends TestCase
{
    #[Test]
    public function returnsNullForNonPlaceholderPath(): void
    {
        $request = $this->createRequest('/some/other/path');
        self::assertNull(RequestParser::parse($request));
    }

    #[Test]
    public function parsesBasicDimensions(): void
    {
        $request = $this->createRequest('/placeholder/600x400');
        $result = RequestParser::parse($request);

        self::assertInstanceOf(PlaceholderRequest::class, $result);
        self::assertSame(600, $result->width);
        self::assertSame(400, $result->height);
        self::assertSame('cccccc', $result->bg);
        self::assertSame('333333', $result->textColor);
        self::assertSame('png', $result->format);
    }

    #[Test]
    public function parsesWithBgColor(): void
    {
        $request = $this->createRequest('/placeholder/600x400/0066cc');
        $result = RequestParser::parse($request);

        self::assertSame('0066cc', $result->bg);
        self::assertSame('333333', $result->textColor);
    }

    #[Test]
    public function parsesWithBothColors(): void
    {
        $request = $this->createRequest('/placeholder/600x400/0066cc/ffffff');
        $result = RequestParser::parse($request);

        self::assertSame('0066cc', $result->bg);
        self::assertSame('ffffff', $result->textColor);
    }

    #[Test]
    public function parsesFormatQueryParam(): void
    {
        $request = $this->createRequest('/placeholder/600x400', ['format' => 'svg']);
        $result = RequestParser::parse($request);

        self::assertSame('svg', $result->format);
    }

    #[Test]
    public function parsesTextQueryParam(): void
    {
        $request = $this->createRequest('/placeholder/600x400', ['text' => 'Hero Image']);
        $result = RequestParser::parse($request);

        self::assertSame('Hero Image', $result->text);
    }

    #[Test]
    public function returnsNullForInvalidDimensionFormat(): void
    {
        $request = $this->createRequest('/placeholder/abc');
        self::assertNull(RequestParser::parse($request));
    }

    #[Test]
    public function throwsForOutOfRangeDimensions(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $request = $this->createRequest('/placeholder/0x400');
        RequestParser::parse($request);
    }

    #[Test]
    public function throwsForDimensionsTooLarge(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $request = $this->createRequest('/placeholder/5000x400');
        RequestParser::parse($request);
    }

    #[Test]
    public function parsesWithTrailingSlash(): void
    {
        $request = $this->createRequest('/placeholder/600x400/');
        $result = RequestParser::parse($request);

        self::assertInstanceOf(PlaceholderRequest::class, $result);
        self::assertSame(600, $result->width);
    }

    private function createRequest(string $path, array $queryParams = []): ServerRequestInterface
    {
        $uri = $this->createMock(UriInterface::class);
        $uri->method('getPath')->willReturn($path);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->method('getUri')->willReturn($uri);
        $request->method('getQueryParams')->willReturn($queryParams);

        return $request;
    }
}
