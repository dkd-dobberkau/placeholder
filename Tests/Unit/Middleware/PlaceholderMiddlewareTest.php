<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Tests\Unit\Middleware;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\UriInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Wortfreunde\Placeholder\Middleware\PlaceholderMiddleware;

final class PlaceholderMiddlewareTest extends TestCase
{
    #[Test]
    public function delegatesToNextHandlerForNonPlaceholderRequests(): void
    {
        $middleware = new PlaceholderMiddleware();

        $request = $this->createRequest('/some/page');
        $expectedResponse = $this->createMock(ResponseInterface::class);

        $handler = $this->createMock(RequestHandlerInterface::class);
        $handler->expects(self::once())
            ->method('handle')
            ->with($request)
            ->willReturn($expectedResponse);

        $response = $middleware->process($request, $handler);
        self::assertSame($expectedResponse, $response);
    }

    #[Test]
    public function returnsImageResponseForValidPlaceholderRequest(): void
    {
        $middleware = new PlaceholderMiddleware();

        $request = $this->createRequest('/placeholder/200x100');
        $handler = $this->createMock(RequestHandlerInterface::class);
        $handler->expects(self::never())->method('handle');

        $response = $middleware->process($request, $handler);

        self::assertSame(200, $response->getStatusCode());
        self::assertStringContainsString('image/', $response->getHeaderLine('Content-Type'));
        self::assertSame('public, max-age=86400', $response->getHeaderLine('Cache-Control'));
    }

    #[Test]
    public function returnsSvgForSvgFormat(): void
    {
        $middleware = new PlaceholderMiddleware();

        $request = $this->createRequest('/placeholder/200x100', ['format' => 'svg']);
        $handler = $this->createMock(RequestHandlerInterface::class);

        $response = $middleware->process($request, $handler);

        self::assertSame('image/svg+xml', $response->getHeaderLine('Content-Type'));
        $body = (string) $response->getBody();
        self::assertStringStartsWith('<svg', $body);
    }

    #[Test]
    public function returns400ForInvalidDimensions(): void
    {
        $middleware = new PlaceholderMiddleware();

        $request = $this->createRequest('/placeholder/0x400');
        $handler = $this->createMock(RequestHandlerInterface::class);
        $handler->expects(self::never())->method('handle');

        $response = $middleware->process($request, $handler);

        self::assertSame(400, $response->getStatusCode());
    }

    #[Test]
    public function returns400ForDimensionsTooLarge(): void
    {
        $middleware = new PlaceholderMiddleware();

        $request = $this->createRequest('/placeholder/5000x5000');
        $handler = $this->createMock(RequestHandlerInterface::class);
        $handler->expects(self::never())->method('handle');

        $response = $middleware->process($request, $handler);

        self::assertSame(400, $response->getStatusCode());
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
