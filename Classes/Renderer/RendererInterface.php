<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Renderer;

use Wortfreunde\Placeholder\Request\PlaceholderRequest;

interface RendererInterface
{
    public function render(PlaceholderRequest $request): string;

    public function getContentType(): string;
}
