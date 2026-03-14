<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Http\Response;
use Wortfreunde\Placeholder\Renderer\RendererFactory;
use Wortfreunde\Placeholder\Renderer\SvgRenderer;
use Wortfreunde\Placeholder\Request\PlaceholderRequest;
use Wortfreunde\Placeholder\Request\RequestParser;

final class PlaceholderMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        try {
            $placeholderRequest = RequestParser::parse($request);
        } catch (\InvalidArgumentException $e) {
            return $this->createErrorResponse($e->getMessage());
        }

        if ($placeholderRequest === null) {
            return $handler->handle($request);
        }

        $renderer = RendererFactory::create($placeholderRequest->format);
        $imageData = $renderer->render($placeholderRequest);

        $response = new Response();
        $response->getBody()->write($imageData);

        return $response
            ->withHeader('Content-Type', $renderer->getContentType())
            ->withHeader('Cache-Control', 'public, max-age=86400')
            ->withHeader('Content-Length', (string) strlen($imageData));
    }

    private function createErrorResponse(string $message): ResponseInterface
    {
        $errorRequest = new PlaceholderRequest(
            width: 400,
            height: 80,
            bg: 'cc0000',
            textColor: 'ffffff',
            text: 'Error: ' . substr($message, 0, 50),
            format: 'svg',
        );

        $renderer = new SvgRenderer();
        $imageData = $renderer->render($errorRequest);

        $response = new Response();
        $response->getBody()->write($imageData);

        return $response
            ->withStatus(400)
            ->withHeader('Content-Type', 'image/svg+xml')
            ->withHeader('Cache-Control', 'no-cache');
    }
}
