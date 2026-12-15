<?php

declare(strict_types=1);

namespace Period\PrimeKit\Tests\Contract;

use PHPUnit\Framework\TestCase;
use Period\PrimeKit\ImageUtil;

/**
 * R3: per-function guards. orientation/aspectRatio reject non-positive dimensions;
 * ratio/paddingTopPercent guard only their divisor, so other invalid input yields
 * legacy arithmetic results (pinned for compatibility, not an accepted contract).
 */
final class ImageUtilContractTest extends TestCase
{
    public function testRatioGuardsOnlyHeight(): void
    {
        $this->assertSame(-1920 / 1080, ImageUtil::ratio(-1920, 1080));
        $this->assertSame(0.0, ImageUtil::ratio(0, 1080));
        $this->assertSame(0.0, ImageUtil::ratio(1920, 0));
        $this->assertSame(0.0, ImageUtil::ratio(-1920, -1080));
    }

    public function testPaddingTopPercentGuardsOnlyWidth(): void
    {
        $this->assertSame(-56.25, ImageUtil::paddingTopPercent(1920, -1080));
        $this->assertSame(0.0, ImageUtil::paddingTopPercent(1920, 0));
        $this->assertSame(0.0, ImageUtil::paddingTopPercent(0, 1080));
        $this->assertSame(0.0, ImageUtil::paddingTopPercent(-1920, 1080));
    }

    public function testPaddingTopPercentRoundsToFourDecimals(): void
    {
        $this->assertSame(33.3333, ImageUtil::paddingTopPercent(3, 1));
        $this->assertSame(66.6667, ImageUtil::paddingTopPercent(3, 2));
    }

    public function testAspectRatioRejectsNonPositiveAndIntegerMinimum(): void
    {
        $this->assertSame('', ImageUtil::aspectRatio(-1920, 1080));
        $this->assertSame('', ImageUtil::aspectRatio(1920, -1080));
        $this->assertSame('', ImageUtil::aspectRatio(PHP_INT_MIN, 1));
    }

    public function testAspectRatioIsExactAtIntegerLimits(): void
    {
        $this->assertSame(PHP_INT_MAX . ':' . (PHP_INT_MAX - 1), ImageUtil::aspectRatio(PHP_INT_MAX, PHP_INT_MAX - 1));
        $this->assertSame('1:1', ImageUtil::aspectRatio(PHP_INT_MAX, PHP_INT_MAX));
    }

    public function testAspectRatioReducesCoprimeAndNonStandardSizes(): void
    {
        $this->assertSame('683:384', ImageUtil::aspectRatio(1366, 768));
        $this->assertSame('1:1', ImageUtil::aspectRatio(1, 1));
    }

    public function testOrientationRejectsNonPositive(): void
    {
        $this->assertSame('unknown', ImageUtil::orientation(-1920, 1080));
        $this->assertSame('unknown', ImageUtil::orientation(0, 0));
        $this->assertSame('unknown', ImageUtil::orientation(PHP_INT_MIN, PHP_INT_MIN));
        $this->assertSame('landscape', ImageUtil::orientation(PHP_INT_MAX, 1));
    }

    public function testNormalizeSizeKeepsZeroAndPositive(): void
    {
        $this->assertSame(['width' => 0, 'height' => 5], ImageUtil::normalizeSize(0, 5));
        $this->assertSame(['width' => 0, 'height' => 0], ImageUtil::normalizeSize(PHP_INT_MIN, PHP_INT_MIN));
    }
}
