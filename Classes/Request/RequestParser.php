<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Request;

use Psr\Http\Message\ServerRequestInterface;

final class RequestParser
{
    private const string PATH_PREFIX = '/placeholder/';

    /**
     * Returns null if the path does not match /placeholder/...
     * Throws \InvalidArgumentException if the path matches but dimensions are invalid.
     */
    public static function parse(ServerRequestInterface $request): ?PlaceholderRequest
    {
        $path = $request->getUri()->getPath();

        if (!str_starts_with($path, self::PATH_PREFIX)) {
            return null;
        }

        $remainder = substr($path, strlen(self::PATH_PREFIX));
        $remainder = rtrim($remainder, '/');
        $segments = explode('/', $remainder);

        if (empty($segments[0]) || !preg_match('/^(\d+)x(\d+)$/', $segments[0], $matches)) {
            return null;
        }

        $width = (int) $matches[1];
        $height = (int) $matches[2];

        $bg = $segments[1] ?? 'cccccc';
        $textColor = $segments[2] ?? '333333';

        $queryParams = $request->getQueryParams();
        $format = $queryParams['format'] ?? 'png';
        $text = $queryParams['text'] ?? null;

        return new PlaceholderRequest(
            width: $width,
            height: $height,
            bg: $bg,
            textColor: $textColor,
            text: $text,
            format: $format,
        );
    }
}
