
<?php
use PHPUnit\Framework\TestCase;
use Janwalenda\Spectra\RGB;


class RGBTest extends TestCase {
    public function testConstructor() {
        $color = new RGB(255, 0, 0, 0.5);
        $this->assertEquals(255, $color->red);
        $this->assertEquals(0, $color->green);
        $this->assertEquals(0, $color->blue);
        $this->assertEquals(0.5, $color->alpha);
    }

    public function testParseFromStringRGB() {
        $color = RGB::parseFromString('rgb(255, 0, 0)');
        $this->assertEquals(255, $color->red);
        $this->assertEquals(0, $color->green);
        $this->assertEquals(0, $color->blue);
        $this->assertEquals(1.0, $color->alpha);
    }

    public function testParseFromStringRGBA() {
        $color = RGB::parseFromString('rgba(0, 255, 0, 0.75)');
        $this->assertEquals(0, $color->red);
        $this->assertEquals(255, $color->green);
        $this->assertEquals(0, $color->blue);
        $this->assertEquals(0.75, $color->alpha);
    }

    public function testParseFromStringInvalid() {
        $this->expectException(\InvalidArgumentException::class);
        RGB::parseFromString('invalid color string');
    }

    public function testParseFromStringOutOfRange() {
        $this->expectException(\InvalidArgumentException::class);
        RGB::parseFromString('rgb(256, 0, 0)');
    }
}