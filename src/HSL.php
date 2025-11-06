<?php
namespace Janwalenda\Spectra;

/**
 * Represents Hue, Saturation, Lightness color values in degrees and percentages.
 */
class HSL {
    /**
     * Hue value in degrees (0-360)
     */
    public float $hue;

    /**
     * Saturation value as a percentage (0-100%)
     */
    public float $saturation;

    /**
     * Lightness value as a percentage (0-100%)
     */
    public float $lightness;

    /**
     * Creates a new HSL color object
     * @param float $hue Hue in degrees (0-360)
     * @param float $saturation Saturation percentage (0-100)
     * @param float $lightness Lightness percentage (0-100)
     */
    public function __construct(float $hue, float $saturation, float $lightness)
    {
        $this->hue = $hue;
        $this->saturation = $saturation;
        $this->lightness = $lightness;
    }

    /**
     * Creates a HSL object from an HSL string
     * @param string $colorString String in format "hsl(h, s%, l%)"
     * @return HSL New HSL instance
     * @throws \InvalidArgumentException If string format is invalid
     */
    public static function parseFromString(string $colorString): HSL {
        // Expected pattern: hsl(h, s%, l%)
        if (preg_match(
            '/hsl\(\s*([+-]?\d+(?:\.\d+)?)\s*,\s*([+-]?\d+(?:\.\d+)?)%\s*,\s*([+-]?\d+(?:\.\d+)?)%\s*\)/i',
            $colorString,
            $match
        )) {
            $hue = (float)$match[1];
            $saturation = (float)$match[2];
            $lightness = (float)$match[3];

            return new HSL($hue, $saturation, $lightness);
        }

        throw new \InvalidArgumentException('HSL:Invalid string format');
    }
}
