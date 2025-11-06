<?php
use PHPUnit\Framework\TestCase;
use Janwalenda\Spectra\Converter;
use Janwalenda\Spectra\RGB;

class ConverterTest extends TestCase
{
    private Converter $converter;

    protected function setUp(): void
    {
        $this->converter = new Converter();
    }

    // --- 1. Detect Color Type -----------------------------------------------------

    public function testDetectColorTypeRecognizesHex(): void
    {
        $this->assertSame('hex', Converter::detectColorType('#ff00ff'));
        $this->assertSame('hex', Converter::detectColorType('ff00ff'));
        $this->assertNull(Converter::detectColorType('notacolor'));
    }

    public function testDetectColorTypeRecognizesRgb(): void
    {
        $this->assertSame('rgb', Converter::detectColorType('rgb(255, 0, 0)'));
        $this->assertSame('rgb', Converter::detectColorType('rgba(255, 255, 0, 0.5)'));
        $this->assertNull(Converter::detectColorType('rgbx(0,0,0)'));
    }

    public function testDetectColorTypeRecognizesHsl(): void
    {
        $this->assertSame('hsl', Converter::detectColorType('hsl(120, 100%, 50%)'));
        $this->assertNull(Converter::detectColorType('hsla(120, 100%, 50%, 0.3)'));
    }

    public function testDetectColorTypeTransparent(): void
    {
        $this->assertSame('transparent', Converter::detectColorType('transparent'));
    }

    public function testIsHelperMethods(): void
    {
        $this->assertTrue(Converter::isHEX('#abc'));
        $this->assertTrue(Converter::isHEX('#aaa'));
        $this->assertTrue(Converter::isRGB('rgb(10,20,30)'));
        $this->assertTrue(Converter::isRGB('rgba(10,20,30,0.1)'));
        $this->assertTrue(Converter::isHSL('hsl(10,20%,30%)'));
        $this->assertFalse(Converter::isRGB('#fff'));
    }

    // --- 2. HEX → RGB String ------------------------------------------------------

    public function testHexToRgbStringWithoutAlpha(): void
    {
        $result = $this->converter->hexToRGBStringPublic('#ff0000');
        $this->assertSame('rgb(255, 0, 0)', $result);
    }

    public function testHexToRgbStringWithAlpha(): void
    {
        $result = $this->converter->hexToRGBStringPublic('#ff000080'); // semi-transparent
        $this->assertSame('rgba(255, 0, 0, 0.50)', $result);
    }

    public function testHexToRgbThrowsOnInvalidFormat(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->converter->hexToRGBStringPublic('#12345');
    }

    // --- 3. Dynamic Color Handling -----------------------------------------------

    public function testGetDynamicRgbColorFromHex(): void
    {
        $rgb = $this->converter->getDynamicRGBColor('#00ff00');
        $this->assertInstanceOf(RGB::class, $rgb);
        $this->assertSame(0, $rgb->red);
        $this->assertSame(255, $rgb->green);
        $this->assertSame(0, $rgb->blue);
    }

    public function testGetDynamicRgbColorFromTransparent(): void
    {
        $rgb = $this->converter->getDynamicRGBColor('transparent');
        $this->assertSame(0.0, $rgb->alpha);
    }

    public function testGetDynamicRgbColorFromRgbString(): void
    {
        $rgb = $this->converter->getDynamicRGBColor('rgb(10, 20, 30)');
        $this->assertSame(10, $rgb->red);
        $this->assertSame(20, $rgb->green);
        $this->assertSame(30, $rgb->blue);
    }

    public function testGetDynamicOklchColorFromHexReturnsString(): void
    {
        $result = $this->converter->getDynamicOklchColor('#ff0000');
        $this->assertIsString($result);
        $this->assertMatchesRegularExpression('/^\d+\.\d+ \d+\.\d+ \d+(\.\d+)?/', $result);
    }

    public function testGetDynamicOklchColorFromTransparent(): void
    {
        $result = $this->converter->getDynamicOklchColor('transparent');
        $this->assertIsString($result);
    }

    // --- 4. Contrast Calculation --------------------------------------------------

    public function testGetDynamicContrastOklchColorBrightBackground(): void
    {
        // Bright background -> black contrast (#000000)
        $contrast = $this->converter->getDynamicContrastOklchColor('#ffffff');

        $this->assertIsString($contrast);
        $this->assertSame("0 0 0", $contrast);
    }
    
    public function testGetDynamicContrastOklchColorDarkBackground(): void
    {
        // Dark background -> white contrast (#FFFFFF)
        $contrast = $this->converter->getDynamicContrastOklchColor('#000000');

        $this->assertIsString($contrast);
        $this->assertSame("1 0 89.9", $contrast);
    }
}
