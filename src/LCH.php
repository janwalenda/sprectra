<?php
namespace Janwalenda\Spectra;

/**
 * LCH
 *
 * A lightweight representation of the OKLCH color space with
 * an optional alpha channel.
 */
class LCH {
    /**
     * Lightness component (L).
     * Typical domain: [0, 1], not strictly enforced.
     */
    public float $lightness;

    /**
     * Chroma component (C).
     */
    public float $chroma;

    /**
     * Hue component (H) in degrees.
     */
    public float $hue;

    /**
     * Alpha component (A) in percent (0-100).
     */
    public float $alpha;

    /**
     * Create a new LCH color.
     *
     * @param float $lightness Lightness
     * @param float $chroma Chroma
     * @param float $hue Hue (degrees)
     * @param float $alpha Alpha in percent (0-100)
     */
    public function __construct(float $lightness, float $chroma, float $hue, float $alpha = 100) {
        $this->lightness = $lightness;
        $this->chroma = $chroma;
        $this->hue = $hue;
        $this->alpha = $alpha;
    }

    /**
     * Parse from String: okLch(...) or l, c, h, a formats
     *
     * Supported formats:
     *   - oklch(l c h) or okLch(l c h)
     *   - oklch(l c h, a) or okLch(l c h, a)
     *   - l, c, h or l, c, h, a
     *
     * @param string $colorString Input string
     * @return LCH
     * @throws \InvalidArgumentException If the string does not match any supported format
     */
    public static function parseFromString(string $colorString): LCH {
        $trimmed = trim($colorString);

        if (stripos($trimmed, 'oklch(') === 0 || stripos($trimmed, 'okch(') === 0) {
            // Enthält „oklch“ oder „okch“ → farbformat mit evtl. alpha
            // Teste nur die passenden Regexes
            if (preg_match(
                '/^okl?ch\(\s*([+-]?\d+(?:\.\d+)?)\s+([+-]?\d+(?:\.\d+)?)\s+([+-]?\d+(?:\.\d+)?)\s*\)$/i',
                $trimmed,
                $match
            )) {
                return new LCH((float)$match[1], (float)$match[2], (float)$match[3]);
            }

            if (preg_match(
                '/^okl?ch\(\s*([+-]?\d+(?:\.\d+)?)\s+([+-]?\d+(?:\.\d+)?)\s+([+-]?\d+(?:\.\d+)?)\s*,\s*([+-]?\d+(?:\.\d+)?)\s*\)$/i',
                $trimmed,
                $match
            )) {
                return new LCH((float)$match[1], (float)$match[2], (float)$match[3], (float)$match[4]);
            }
        } else {
            // kein ok(l)ch → nur das einfache Zahlenformat prüfen
            if (preg_match(
                '/^([+-]?\d+(?:\.\d+)?)[,\s]+([+-]?\d+(?:\.\d+)?)[,\s]+([+-]?\d+(?:\.\d+)?)(?:[,\s]+([+-]?\d+(?:\.\d+)?))?$/',
                $trimmed,
                $match
            )) {
                return new LCH(
                    (float)$match[1],
                    (float)$match[2],
                    (float)$match[3],
                    isset($match[4]) ? (float)$match[4] : 100.0
                );
            }
        }

        throw new \InvalidArgumentException('LCH:Invalid string format');
    }

}
