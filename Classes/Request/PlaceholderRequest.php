<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Request;

final readonly class PlaceholderRequest
{
    private const int MIN_DIMENSION = 1;
    private const int MAX_DIMENSION = 3000;
    private const string DEFAULT_BG = 'cccccc';
    private const string DEFAULT_TEXT_COLOR = '333333';
    private const string DEFAULT_FORMAT = 'png';
    private const int MAX_TEXT_LENGTH = 100;
    private const array VALID_FORMATS = ['png', 'svg', 'webp'];
    private const string HEX_COLOR_PATTERN = '/^[0-9a-fA-F]{3}$|^[0-9a-fA-F]{6}$/';

    public int $width;
    public int $height;
    public string $bg;
    public string $textColor;
    public string $text;
    public string $format;

    public function __construct(
        int $width,
        int $height,
        string $bg = self::DEFAULT_BG,
        string $textColor = self::DEFAULT_TEXT_COLOR,
        ?string $text = null,
        string $format = self::DEFAULT_FORMAT,
    ) {
        if ($width < self::MIN_DIMENSION || $width > self::MAX_DIMENSION) {
            throw new \InvalidArgumentException(
                sprintf('Width must be between %d and %d, got %d', self::MIN_DIMENSION, self::MAX_DIMENSION, $width)
            );
        }
        if ($height < self::MIN_DIMENSION || $height > self::MAX_DIMENSION) {
            throw new \InvalidArgumentException(
                sprintf('Height must be between %d and %d, got %d', self::MIN_DIMENSION, self::MAX_DIMENSION, $height)
            );
        }

        $this->width = $width;
        $this->height = $height;
        $this->bg = preg_match(self::HEX_COLOR_PATTERN, $bg) ? $bg : self::DEFAULT_BG;
        $this->textColor = preg_match(self::HEX_COLOR_PATTERN, $textColor) ? $textColor : self::DEFAULT_TEXT_COLOR;
        $this->format = in_array($format, self::VALID_FORMATS, true) ? $format : self::DEFAULT_FORMAT;

        $cleanText = $text ?? ($width . 'x' . $height);
        $cleanText = preg_replace('/[\x00-\x1F\x7F]/', '', $cleanText);
        $this->text = mb_substr($cleanText, 0, self::MAX_TEXT_LENGTH);
    }
}
