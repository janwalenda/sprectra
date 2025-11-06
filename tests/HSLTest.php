
<?php
use PHPUnit\Framework\TestCase;
use Janwalenda\Spectra\HSL;


class HSLTest extends TestCase
{
    public function testConstructor()
    {
        $hsl = new HSL(180.0, 50.0, 75.0);
        $this->assertEquals(180.0, $hsl->hue);
        $this->assertEquals(50.0, $hsl->saturation); 
        $this->assertEquals(75.0, $hsl->lightness);
    }

    public function testParseFromValidString()
    {
        $hsl = HSL::parseFromString('hsl(180, 50%, 75%)');
        $this->assertEquals(180.0, $hsl->hue);
        $this->assertEquals(50.0, $hsl->saturation);
        $this->assertEquals(75.0, $hsl->lightness);
    }

    public function testParseFromStringWithDecimals() 
    {
        $hsl = HSL::parseFromString('hsl(180.5, 50.5%, 75.5%)');
        $this->assertEquals(180.5, $hsl->hue);
        $this->assertEquals(50.5, $hsl->saturation);
        $this->assertEquals(75.5, $hsl->lightness);
    }

    public function testParseFromStringWithSpaces()
    {
        $hsl = HSL::parseFromString('hsl( 180 , 50% , 75% )');
        $this->assertEquals(180.0, $hsl->hue);
        $this->assertEquals(50.0, $hsl->saturation);
        $this->assertEquals(75.0, $hsl->lightness);
    }

    public function testParseFromInvalidString()
    {
        $this->expectException(\InvalidArgumentException::class);
        HSL::parseFromString('invalid');
    }
}