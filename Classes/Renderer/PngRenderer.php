<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Renderer;

use Wortfreunde\Placeholder\Request\PlaceholderRequest;

final class PngRenderer extends AbstractGdRenderer
{
    public function render(PlaceholderRequest $request): string
    {
        $image = $this->createImage($request);

        ob_start();
        imagepng($image);
        $data = ob_get_clean();
        imagedestroy($image);

        return $data;
    }

    public function getContentType(): string
    {
        return 'image/png';
    }
}
