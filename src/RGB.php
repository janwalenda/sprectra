<?php
namespace Janwalenda\Spectra;

/**
 * Represents Red, Green, Blue color values with an optional Alpha channel (transparency).
 */
class RGB {
    /**
     * Red component value (0-255)
     */
    public int $red;

    /**
     * Green component value (0-255)
     */
    public int $green;

    /**
     * Blue component value (0-255)
     */
    public int $blue;

    /**
     * Alpha channel value representing transparency.
     */
    public float $alpha = 1;

    /**
     * Creates a new RGB color object
     * @param int $red Red component (0-255)
     * @param int $green Green component (0-255)
     * @param int $blue Blue component (0-255)
     * @param float $alpha Alpha channel (transparency, 0-1). Default is 1.0.
     */
    public function __construct(int $red, int $green, int $blue, float $alpha = 1.0) {
        $this->red = $red;
        $this->green = $green;
        $this->blue = $blue;
        $this->alpha = $alpha;

        if($this->rgbOutOfRange()) {
            throw new \InvalidArgumentException('RGB:One or more components are out of range');
        }
    }

    /**
     * Check whether any RGBA component is outside its valid range.
     *
     * Valid ranges:
     *  - red, green, blue: 0 through 255 (inclusive)
     *  - alpha: 0.0 through 1.0 (inclusive)
     *
     * Returns true if any of the color components are out of their respective ranges,
     * otherwise returns false.
     *
     * @return bool True when one or more components are out of range, false otherwise.
     */
    private function rgbOutOfRange(): bool {
        return $this->red < 0 || 
            $this->red > 255 || 
            $this->green < 0 || 
            $this->green > 255 || 
            $this->blue < 0 || 
            $this->blue > 255 || 
            $this->alpha < 0.0 || 
            $this->alpha > 1.0;
    }

    /**
     * Creates a RGB object from an RGB or RGBA string
     * @param string $colorString String in format "rgb(r, g, b)" or "rgba(r, g, b, a)"
     * @return RGB New RGB instance
     * @throws \InvalidArgumentException If string format is invalid
     */
    public static function parseFromString(string $colorString): RGB {
        $trimmed = trim($colorString);

        // Decide rgb / rgba
        if (stripos($trimmed, 'rgb(') === 0) {
            if (preg_match(
                '/^rgb\(\s*([0-9]{1,3})\s*,\s*([0-9]{1,3})\s*,\s*([0-9]{1,3})\s*\)$/i',
                $trimmed,
                $match
            )) {
                return new RGB(
                    (int)$match[1],
                    (int)$match[2],
                    (int)$match[3]
                );
            }
        } elseif (stripos($trimmed, 'rgba(') === 0) {
            if (preg_match(
                '/^rgba\(\s*([0-9]{1,3})\s*,\s*([0-9]{1,3})\s*,\s*([0-9]{1,3})\s*,\s*([0-9]*\.?[0-9]+)\s*\)$/i',
                $trimmed,
                $match
            )) {
                return new RGB(
                    (int)$match[1],
                    (int)$match[2],
                    (int)$match[3],
                    (float)$match[4]
                );
            }
        }

        throw new \InvalidArgumentException('RGB:Invalid string format');
    }
}
