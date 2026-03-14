<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractTagBasedViewHelper;

final class ImageViewHelper extends AbstractTagBasedViewHelper
{
    protected $tagName = 'img';

    public function initializeArguments(): void
    {
        parent::initializeArguments();
        $this->registerUniversalTagAttributes();
        $this->registerArgument('width', 'int', 'Image width', true);
        $this->registerArgument('height', 'int', 'Image height', true);
        $this->registerArgument('bg', 'string', 'Background hex color', false, 'cccccc');
        $this->registerArgument('textColor', 'string', 'Text hex color', false, '333333');
        $this->registerArgument('text', 'string', 'Display text', false, '');
        $this->registerArgument('format', 'string', 'Image format (png, svg, webp)', false, 'png');
        $this->registerArgument('alt', 'string', 'Alt text', false, 'Placeholder');
    }

    public function render(): string
    {
        $url = self::buildUrl(
            (int) $this->arguments['width'],
            (int) $this->arguments['height'],
            $this->arguments['bg'],
            $this->arguments['textColor'],
            $this->arguments['text'] ?: null,
            $this->arguments['format'],
        );

        $this->tag->addAttribute('src', $url);
        $this->tag->addAttribute('alt', $this->arguments['alt']);
        $this->tag->addAttribute('width', (string) $this->arguments['width']);
        $this->tag->addAttribute('height', (string) $this->arguments['height']);

        return $this->tag->render();
    }

    public static function buildUrl(
        int $width,
        int $height,
        string $bg = 'cccccc',
        string $textColor = '333333',
        ?string $text = null,
        string $format = 'png',
    ): string {
        $path = '/placeholder/' . $width . 'x' . $height;

        if ($textColor !== '333333') {
            $path .= '/' . $bg . '/' . $textColor;
        } elseif ($bg !== 'cccccc') {
            $path .= '/' . $bg;
        }

        $query = [];
        if ($text !== null && $text !== '') {
            $query['text'] = $text;
        }
        if ($format !== 'png') {
            $query['format'] = $format;
        }

        if (!empty($query)) {
            $path .= '?' . http_build_query($query);
        }

        return $path;
    }
}
