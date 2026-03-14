<?php

declare(strict_types=1);

namespace Wortfreunde\Placeholder\Tests\Unit\ViewHelpers;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Wortfreunde\Placeholder\ViewHelpers\ImageViewHelper;

final class ImageViewHelperTest extends TestCase
{
    #[Test]
    public function buildsBasicUrl(): void
    {
        $url = ImageViewHelper::buildUrl(600, 400);
        self::assertSame('/placeholder/600x400', $url);
    }

    #[Test]
    public function buildsUrlWithBgColor(): void
    {
        $url = ImageViewHelper::buildUrl(600, 400, bg: '0066cc');
        self::assertSame('/placeholder/600x400/0066cc', $url);
    }

    #[Test]
    public function buildsUrlWithBothColors(): void
    {
        $url = ImageViewHelper::buildUrl(600, 400, bg: '0066cc', textColor: 'ffffff');
        self::assertSame('/placeholder/600x400/0066cc/ffffff', $url);
    }

    #[Test]
    public function buildsUrlWithTextColorRequiresBg(): void
    {
        $url = ImageViewHelper::buildUrl(600, 400, textColor: 'ffffff');
        self::assertSame('/placeholder/600x400/cccccc/ffffff', $url);
    }

    #[Test]
    public function buildsUrlWithFormat(): void
    {
        $url = ImageViewHelper::buildUrl(600, 400, format: 'svg');
        self::assertSame('/placeholder/600x400?format=svg', $url);
    }

    #[Test]
    public function buildsUrlWithText(): void
    {
        $url = ImageViewHelper::buildUrl(600, 400, text: 'Hero Image');
        self::assertSame('/placeholder/600x400?text=Hero+Image', $url);
    }

    #[Test]
    public function buildsUrlWithAllParams(): void
    {
        $url = ImageViewHelper::buildUrl(600, 400, bg: '0066cc', textColor: 'fff', text: 'Test', format: 'webp');
        self::assertSame('/placeholder/600x400/0066cc/fff?text=Test&format=webp', $url);
    }

    #[Test]
    public function doesNotAddDefaultFormat(): void
    {
        $url = ImageViewHelper::buildUrl(600, 400, format: 'png');
        self::assertSame('/placeholder/600x400', $url);
    }
}
