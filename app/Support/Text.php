<?php

namespace App\Support;

/**
 * Text clean-up for content that is written outside this codebase (blog posts
 * come from the shared admin panel database).
 */
class Text
{
    /** Every way an em dash can be stored: the character and its HTML entities. */
    protected const EM_DASH = '(?:—|&mdash;|&#0*8212;|&#x0*2014;)';

    /**
     * Remove em dashes from plain text: "brick — and mortar" becomes
     * "brick, and mortar", and a number range "10—15" becomes "10-15".
     */
    public static function withoutEmDashes(?string $text): string
    {
        $text = (string) $text;

        if ($text === '' || ! preg_match('/' . static::EM_DASH . '/iu', $text)) {
            return $text;
        }

        $dash = static::EM_DASH;

        // Number ranges keep a plain hyphen.
        $text = preg_replace('/(\d)\s*' . $dash . '\s*(?=[$£€]?\d)/iu', '$1-', $text);
        // A dash that opens the text (quote attributions) is simply dropped.
        $text = preg_replace('/^(\s*)' . $dash . '\s*/iu', '$1', $text);
        // A dash straight before closing punctuation, or at the very end, adds nothing.
        $text = preg_replace('/\s*' . $dash . '\s*(?=[.,;:!?)]|$)/iu', '', $text);
        // Everything else reads as a comma.
        $text = preg_replace('/\s*' . $dash . '\s*/iu', ', ', $text);

        return preg_replace('/,\s*,/u', ',', $text);
    }

    /**
     * The same for HTML: only visible text and the content / alt / title
     * attributes are touched, so links and image paths are never rewritten.
     */
    public static function htmlWithoutEmDashes(?string $html): string
    {
        $html = (string) $html;

        if ($html === '' || ! preg_match('/' . static::EM_DASH . '/iu', $html)) {
            return $html;
        }

        $parts = preg_split('/(<[^>]*>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($parts === false) {
            return $html;
        }

        foreach ($parts as $i => $part) {
            if ($i % 2 === 0) {
                $parts[$i] = static::withoutEmDashes($part);

                continue;
            }

            $parts[$i] = preg_replace_callback(
                '/\b(content|alt|title)\s*=\s*("[^"]*"|\'[^\']*\')/iu',
                function ($m) {
                    $quote = $m[2][0];

                    return $m[1] . '=' . $quote . static::withoutEmDashes(substr($m[2], 1, -1)) . $quote;
                },
                $part
            );
        }

        return implode('', $parts);
    }
}
