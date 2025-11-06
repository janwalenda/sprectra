
<?php
use PHPUnit\Framework\TestCase;
use Janwalenda\Spectra\LCH;


final class LCHTest extends TestCase
{
    public function testParseOklchWithoutAlpha()
    {
        $c = LCH::parseFromString('oklch(50 10 180)');
        $this->assertSame(50.0, $c->lightness);
        $this->assertSame(10.0, $c->chroma);
        $this->assertSame(180.0, $c->hue);
        $this->assertSame(100.0, $c->alpha);
    }

    public function testParseOkchWithAlpha()
    {
        $c = LCH::parseFromString('okch(12.3 4.56 78.9, 50.5)');
        $this->assertSame(12.3, $c->lightness);
        $this->assertSame(4.56, $c->chroma);
        $this->assertSame(78.9, $c->hue);
        $this->assertSame(50.5, $c->alpha);
    }

    public function testParseCommaSeparatedWithAlpha()
    {
        $c = LCH::parseFromString('12, 34, 56, 75');
        $this->assertSame(12.0, $c->lightness);
        $this->assertSame(34.0, $c->chroma);
        $this->assertSame(56.0, $c->hue);
        $this->assertSame(75.0, $c->alpha);
    }

    public function testParseSpaceSeparatedDefaultsAlpha()
    {
        $c = LCH::parseFromString('1.1 2.2 3.3');
        $this->assertSame(1.1, $c->lightness);
        $this->assertSame(2.2, $c->chroma);
        $this->assertSame(3.3, $c->hue);
        $this->assertSame(100.0, $c->alpha);
    }

    public function testInvalidStringThrowsException()
    {
        $this->expectException(\InvalidArgumentException::class);
        LCH::parseFromString('not a color');
    }
}