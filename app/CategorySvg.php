<?php

namespace App;

use DOMDocument;
use DOMElement;
use Illuminate\Validation\ValidationException;

final class CategorySvg
{
    private const NS = 'http://www.w3.org/2000/svg';
    private const ELEMENTS = 'svg g defs path rect circle ellipse line polyline polygon title desc style linearGradient radialGradient stop clipPath mask pattern symbol use text tspan';
    private const ATTRS = 'id class version viewBox preserveAspectRatio width height x y x1 x2 y1 y2 cx cy r rx ry fx fy fr dx dy d points pathLength transform gradientUnits gradientTransform spreadMethod offset clipPathUnits maskUnits maskContentUnits patternUnits patternContentUnits patternTransform';
    private const PAINT = 'fill fill-rule fill-opacity stroke stroke-width stroke-opacity stroke-dasharray stroke-dashoffset stroke-linecap stroke-linejoin stroke-miterlimit opacity clip-rule clip-path mask color stop-color stop-opacity display visibility vector-effect paint-order shape-rendering font-family font-size font-weight text-anchor dominant-baseline';

    private static function reject(): never
    {
        throw ValidationException::withMessages(['image' => 'Use a static SVG with outlined artwork, or export the icon as a transparent PNG.']);
    }

    // Rebuild a standalone drawing. Never publish the original XML or its processing instructions.
    public static function clean(string $xml): string
    {
        if (str_contains($xml, "\0") || !preg_match('//u', $xml) || preg_match('/<!ENTITY|<!DOCTYPE[^>]*\[/i', $xml)) {
            self::reject();
        }
        $source = new DOMDocument();
        if (!@$source->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)
            || $source->documentElement?->localName !== 'svg') {
            self::reject();
        }
        $out = new DOMDocument('1.0', 'UTF-8');
        $out->appendChild(self::copy($source->documentElement, $out, 0));
        return $out->saveXML($out->documentElement);
    }

    private static function copy(DOMElement $node, DOMDocument $out, int $depth): DOMElement
    {
        $tag = $node->localName;
        if ($depth > 48 || !in_array($tag, explode(' ', self::ELEMENTS), true)
            || !in_array($node->namespaceURI, [null, self::NS], true)) {
            self::reject();
        }
        $clean = $out->createElementNS(self::NS, $tag);
        foreach ($node->attributes as $attr) {
            $name = $attr->localName;
            $value = trim($attr->value);
            if (str_starts_with(strtolower($name), 'on')) {
                self::reject();
            }
            if ($name === 'href') {
                if (!preg_match('/^#[a-zA-Z0-9_.:-]+$/D', $value)) {
                    self::reject();
                }
            } elseif ($name === 'style' || in_array($name, explode(' ', self::PAINT), true)) {
                self::checkCss($value);
            } elseif (!in_array($name, explode(' ', self::ATTRS), true)) {
                continue;
            }
            $clean->setAttribute($name, $value);
        }
        if ($tag === 'style') {
            self::checkCss($node->textContent);
            $clean->appendChild($out->createTextNode($node->textContent));
            return $clean;
        }
        foreach ($node->childNodes as $child) {
            if ($child instanceof DOMElement) {
                if (!in_array($child->localName, ['metadata', 'namedview'], true)) {
                    $clean->appendChild(self::copy($child, $out, $depth + 1));
                }
            } elseif ($child instanceof \DOMText && in_array($tag, ['title','desc','text','tspan'], true)) {
                $clean->appendChild($out->createTextNode($child->nodeValue));
            }
        }
        return $clean;
    }

    private static function checkCss(string $css): void
    {
        // Permit local gradients and clips, never remote references or embedded resources.
        $css = preg_replace('~url\(\s*["\x27]?#[\w.:-]+["\x27]?\s*\)~i', '', $css);
        if (strpbrk($css, "@\\/<>") !== false || preg_match('/(?:url|image|src|expression|var|attr)\s*\(|image-set|javascript:|data:/i', $css)) {
            self::reject();
        }
    }
}
