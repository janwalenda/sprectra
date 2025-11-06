<?php
namespace Janwalenda\Spectra;

/**
 * Class OkLchConverter
 *
 * This class provides conversion utilities between HEX, RGB(A), HSL(A), and OKLCH color spaces.
 *
 * @author  Jan Walenda
 * @license MIT License (BuiltWithJavaScript)
 * @link    https://github.com/builtwithjavascript/oklch-converter
 *
 * Original project licensed under the MIT License:
 *
 * MIT License
 * Copyright (c) 2024 BuiltWithJavaScript
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included
 * in all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND,
 * EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF
 * MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT.
 * IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM,
 * DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR
 * OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE
 * USE OR OTHER DEALINGS IN THE SOFTWARE.
 *
 * Notes:
 * - Adapted and ported to PHP for integration into the
 *   Janwalenda\Spectra namespace.
 * - Some algorithms have been adjusted for PHP’s type system and numeric handling.
 * - The goal is to maintain compatibility with standard web color formats
 *   (HEX, RGB, HSL) while enabling conversion to and from OKLCH.
 */
class Converter {
    /**
     * Regular expressions used to detect color formats.
     * Keys are color type identifiers and values are corresponding PHP regex patterns.
     *
     * @var array<string,string>
     */
    private static array $colorRegex = [
        // Supports rgb/rgba, with optional alpha
        'rgb' => "/^[Rr][Gg][Bb][\(](((([\d]{1,3})[\,]{0,1})[\s]*){3})[\)]|[Rr][Gg][Bb][Aa][\(](((([\d]{1,3}|[\d\.]{1,3})[\,]{0,1})[\s]*){4})[\)]/",
        // Hex with optional alpha: #RGB, #RRGGBB, or #RRGGBBAA
        'hex' => "/^#?([A-Fa-f0-9]{8}|[A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/",
        // HSL/HSLA with optional alpha
        'hsl' => "/[Hh][Ss][Ll][\(](((([\d]{1,3}|[\d\%]{2,4})[\,]{0,1})[\s]*){3})[\)]/",
    ];

    /**
     * Detects the colortype of a given string.
     *
     * @param string $color The color string to test (e.g., "rgb(255,0,0)", "#ff0000", "oklch(50 20 340)").
     * @param string|null $checkFor   Optional filter to test a specific type only (e.g., 'rgb', 'hex', 'hsl').
     *
     * @return string|null The detected type ('rgb', 'hex', 'hsl') or 'transparent' if color is the literal "transparent",
     *                     or null if no match was found.
     */
    public static function detectColorType(string $color, ?string $checkFor = null)
    {
        if ($color === 'transparent') {
            return 'transparent';
        }

        foreach (self::$colorRegex as $type => $regex) {
            if (!empty($checkFor) && $checkFor !== $type) {
                continue;
            }

            if (preg_match($regex, $color) === 1) {
                return $type;
            }
        }

        return null;
    }

    public static function isRGB(string $color): bool {
        return self::detectColorType($color, 'rgb') === 'rgb';
    }

    public static function isHSL(string $color): bool {
        return self::detectColorType($color, 'hsl') === 'hsl';
    }

    public static function isHEX(string $color): bool {
        return self::detectColorType($color, 'hex') === 'hex';
    }

    /**
     * Converts an RGB object to an RGB(A) CSS string.
     * If alpha is present and represents partial transparency (alpha < 1), uses rgba. Otherwise, uses rgb.
     *
     * @param RGB $rgb
     * @return string
     */
    private function rgbToString(RGB $rgb): string
    {
        // Output rgba only when alpha exists and represents partial transparency.
        if (isset($rgb->alpha) && (float)$rgb->alpha < 1.0) {
            // Ensure alpha is formatted with dot as decimal separator
            $alpha = (float) $rgb->alpha;
            $alphaStr = number_format($alpha, 2, '.', '');
            return "rgba({$rgb->red}, {$rgb->green}, {$rgb->blue}, {$alphaStr})";
        }

        // Default to rgb without alpha
        return "rgb({$rgb->red}, {$rgb->green}, {$rgb->blue})";
    }

    /**
     * Converts a hex color string to an RGB object.
     *
     * Supports:
     *  - #RGB
     *  - #RRGGBB
     *  - #RRGGBBAA
     *
     * @param string $hex
     * @return RGB
     */
    private function hexToRGB(string $hex): RGB
    {
        // Remove leading '#'
        $hex = ltrim($hex, '#');

        // Short form #rgb -> #rrggbb
        if (strlen($hex) === 3) {
            $r = intval(hexdec(str_repeat($hex[0], 2)));
            $g = intval(hexdec(str_repeat($hex[1], 2)));
            $b = intval(hexdec(str_repeat($hex[2], 2)));

            return new RGB($r, $g, $b);
        }

        // Long form #rrggbb
        if (strlen($hex) === 6) {
            $r = intval(hexdec(substr($hex, 0, 2)));
            $g = intval(hexdec(substr($hex, 2, 2)));
            $b = intval(hexdec(substr($hex, 4, 2)));

            return new RGB($r, $g, $b);
        }

        // Long form with alpha: #rrggbbaa
        if (strlen($hex) === 8) {
            $r = intval(hexdec(substr($hex, 0, 2)));
            $g = intval(hexdec(substr($hex, 2, 2)));
            $b = intval(hexdec(substr($hex, 4, 2)));
            $a = floatval(hexdec(substr($hex, 6, 2)));

            // Normalize alpha from 0-255 to 0.0-1.0 to be consistent with rgba conventions
            $alpha = round($a / 255.0, 4);

            return new RGB($r, $g, $b, $alpha);
        }

        throw new \InvalidArgumentException('hex color: invalid format');
    }

    /**
     * Returns the RGB string for a hex color.
     *
     * @param string $hex
     * @return string
     */
    private function hexToRGBString(string $hex): string
    {
        $rgb = $this->hexToRGB($hex);

        return $this->rgbToString($rgb);
    }

    /**
     * Converts an OKLCH color to RGB.
     * 
     * Algorithm adapted from:
     * https://en.wikipedia.org/wiki/HSL_and_HSV#Color_conversion_formulae
     *
     * @param HSL $hsl
     * @return RGB
     */
    private function hslToRGB(HSL $hsl): RGB
    {
        $h = $hsl->hue;
        $s = $hsl->saturation;
        $l = $hsl->lightness ;

        if ($s == 0) {
            $r = $g = $b = $l;
        } else {
            $h = $h / 360.0;
            $q = ($l < 0.5) ? ($l * (1 + $s)) : ($l + $s - $l * $s);
            $p = 2 * $l - $q;

            $r = $this->hue2rgb($p, $q, $h + 1.0/3.0);
            $g = $this->hue2rgb($p, $q, $h);
            $b = $this->hue2rgb($p, $q, $h - 1.0/3.0);
        }

        return new RGB(
            (int)round($r * 255.0),
            (int)round($g * 255.0),
            (int)round($b * 255.0)
        );
    }

    /**
     * Helper for hslToRGB: converts hue to RGB component.
     *
     * @param float $p
     * @param float $q
     * @param float $t
     * @return float
     */
    private function hue2rgb(float $p, float $q, float $t): float
    {
        if ($t < 0) $t += 1;
        if ($t > 1) $t -= 1;
        if ($t < 1.0/6.0) return $p + ($q - $p) * 6.0 * $t;
        if ($t < 1.0/2.0) return $q;
        if ($t < 2.0/3.0) return $p + ($q - $p) * (2.0/3.0 - $t) * 6.0;

        return $p;
    }

    /**
     * Converts an RGB color to OKLCH color space (LCH).
     * 
     * Algorithm adapted from:
     * https://bottosson.github.io/posts/oklab/#converting-from-linear-srgb-to-oklab
     *
     * @param RGB $rgb
     * @return LCH
     */
    private function rgbToOklch(RGB $rgb): LCH
    {
        // 1. Normalize RGB 0-255 -> 0-1
        $r = $rgb->red / 255.0;
        $g = $rgb->green / 255.0;
        $b = $rgb->blue / 255.0;

        // 2. Linearize
        $toLinear = fn($v) => ($v <= 0.04045) ? ($v / 12.92) : pow(($v + 0.055) / 1.055, 2.4);
        $r = $toLinear($r);
        $g = $toLinear($g);
        $b = $toLinear($b);

        // 3. Convert linear RGB to LMS (OKLab matrix)
        $l = 0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b;
        $m = 0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b;
        $s = 0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b;

        // 4. Non-linear transform
        $l_ = pow($l, 1/3);
        $m_ = pow($m, 1/3);
        $s_ = pow($s, 1/3);

        // 5. Convert to OKLab
        $L = 0.2104542553 * $l_ + 0.7936177850 * $m_ - 0.0040720468 * $s_;
        $a = 1.9779984951 * $l_ - 2.4285922050 * $m_ + 0.4505937099 * $s_;
        $b_ = 0.0259040371 * $l_ + 0.7827717662 * $m_ - 0.8086757660 * $s_;

        // 6. Convert OKLab -> OKLCH
        $C = sqrt($a * $a + $b_ * $b_);
        $H = atan2($b_, $a) * 180 / M_PI;
        if ($H < 0) $H += 360;

        // 7. Round for practical use
        $L = round($L, 4);
        $C = round($C, 4);
        $H = round($H, 1);

        // Ensure alpha is normalized (RGB->alpha expected to be 0..1); convert to percent for TLCH
        $alphaPercent = 100.0;

        if (isset($rgb->alpha)) {
            $alphaPercent = round((float)$rgb->alpha * 100.0, 2);
        }

        return new LCH($L, $C, $H, $alphaPercent);
    }


    /**
     * Converts an OKLCH color to an OKLCH string: "L C H" with optional alpha.
     *
     * @param RGB $rgb
     * @return string
     */
    private function rgbToOklchString(RGB $rgb): string
    {
        $oklch = $this->rgbToOklch($rgb);
        $oklchString = "{$oklch->lightness} {$oklch->chroma} {$oklch->hue}";

        // alpha kept as percent (0..100). Output only when set and less than 100.
        if (isset($oklch->alpha) && (float)$oklch->alpha < 100.0) {
            $alphaStr = number_format((float)$oklch->alpha, 2, '.', '');
            $oklchString .= " / {$alphaStr}%";
        }

        return "oklch({$oklchString})";
    }

    /**
     * Converts a hex color to an OKLCH string.
     *
     * @param string $hex
     * @return string
     */
    private function hexToOklchString(string $hex): string
    {
        $rgb = $this->hexToRGB($hex);

        return $this->rgbToOklchString($rgb);
    }

    /**
     * Converts an HSL color to an OKLCH string.
     *
     * @param HSL $hsl
     * @return string
     */
    private function hslToOklchString(HSL $hsl): string
    {
        $rgb = $this->hslToRGB($hsl);

        return $this->rgbToOklchString($rgb);
    }

    /**
     * Public wrapper to convert a hex color to an RGB string (rgb/rgba).
     *
     * @param string $hex
     * @return string
     */
    public function hexToRGBStringPublic(string $hex): string {
        return $this->hexToRGBString($hex);
    }

    /**
     * Determine the RGB color value for a given color string (dynamic input formats supported).
     *
     * Supported input formats: hex, hsl, rgb(a), or "transparent".
     *
     * @param string $color
     * @return RGB
     */
    public function getDynamicRGBColor(string $color): RGB
    {
        $type = self::detectColorType($color);

        switch ($type) {
            case 'hex':
                return $this->hexToRGB($color);
            case 'hsl':
                return $this->hslToRGB(HSL::parseFromString($color));
            case 'rgb':
                return RGB::parseFromString($color);
            case 'transparent':
                return new RGB(0, 0, 0, 0.0);
            default:
                return new RGB(0, 0, 0);
        }
    }

    /**
     * Get the OKLCH string for a dynamic color input.
     *
     * @param string $color
     * @return string
     */
    public function getDynamicOklchColor(string $color): string
    {
        $type = self::detectColorType($color);

        switch ($type) {
            case 'hex':
                return $this->hexToOklchString($color);
            case 'hsl':
                return $this->hslToOklchString(HSL::parseFromString($color));
            case 'rgb':
                return $this->rgbToOklchString(RGB::parseFromString($color));
            case 'transparent':
                return $this->rgbToOklchString(new RGB(0, 0, 0, 0.0));
            default:
                return $color;
        }
    }

    /**
     * Compute a contrasting color in OKLCH space for a given color input.
     * It converts to RGB, computes brightness, picks black or white for contrast,
     * and returns the corresponding OKLCH string.
     *
     * @param string $color
     * @return string OKLCH string representing the contrast color
     */
    public function getDynamicContrastOklchColor(string $color): string
    {
        $c = $this->getDynamicRGBColor($color);
        $brightness = (($c->red * 299) + ($c->green * 587) + ($c->blue * 114)) / 1000;
        $contrast = $brightness > 125 ? '#000000' : '#FFFFFF';

        return $this->hexToOklchString($contrast);
    }
}
