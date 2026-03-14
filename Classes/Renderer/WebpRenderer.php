<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Renderer;

use Wortfreunde\Placeholder\Request\PlaceholderRequest;

final class WebpRenderer extends AbstractGdRenderer
{
    private readonly bool $webpSupported;

    public function __construct()
    {
        $this->webpSupported = function_exists('imagewebp')
            && (imagetypes() & IMG_WEBP) !== 0;
    }

    public function render(PlaceholderRequest $request): string
    {
        $image = $this->createImage($request);

        ob_start();
        if ($this->webpSupported) {
            imagewebp($image);
        } else {
            imagepng($image);
        }
        $data = ob_get_clean();
        imagedestroy($image);

        return $data;
    }

    public function getContentType(): string
    {
        return $this->webpSupported ? 'image/webp' : 'image/png';
    }
}
