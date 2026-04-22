<?php

namespace App\Support;

use JsonException;

class JsonHighlighter
{
    public static function render(mixed $value): string
    {
        $json = self::normalizeJson($value);

        $length = strlen($json);
        $i = 0;
        $out = '';

        while ($i < $length) {
            $char = $json[$i];

            if ($char === '"') {
                [$token, $nextIndex] = self::consumeString($json, $i);
                $escaped = e($token);

                $j = $nextIndex;
                while ($j < $length && ctype_space($json[$j])) {
                    $j++;
                }

                $isKey = $j < $length && $json[$j] === ':';
                $class = $isKey ? 'json-key' : 'json-string';

                $out .= '<span class="' . $class . '">' . $escaped . '</span>';
                $i = $nextIndex;
                continue;
            }

            if (self::startsWithKeyword($json, $i, 'true')) {
                $out .= '<span class="json-boolean">true</span>';
                $i += 4;
                continue;
            }

            if (self::startsWithKeyword($json, $i, 'false')) {
                $out .= '<span class="json-boolean">false</span>';
                $i += 5;
                continue;
            }

            if (self::startsWithKeyword($json, $i, 'null')) {
                $out .= '<span class="json-null">null</span>';
                $i += 4;
                continue;
            }

            if ($char === '-' || ctype_digit($char)) {
                [$numberToken, $nextIndex] = self::consumeNumber($json, $i);

                if ($numberToken !== null) {
                    $out .= '<span class="json-number">' . e($numberToken) . '</span>';
                    $i = $nextIndex;
                    continue;
                }
            }

            if (str_contains('{}[]:,', $char)) {
                $out .= '<span class="json-punctuation">' . e($char) . '</span>';
                $i++;
                continue;
            }

            $out .= e($char);
            $i++;
        }

        return $out;
    }

    protected static function normalizeJson(mixed $value): string
    {
        if (is_string($value)) {
            try {
                $decoded = json_decode($value, true, 512, JSON_THROW_ON_ERROR);

                return json_encode(
                    $decoded,
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
                );
            } catch (JsonException) {
                return $value;
            }
        }

        try {
            return json_encode(
                $value,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            );
        } catch (JsonException) {
            return json_encode(
                ['error' => 'Unable to encode value as JSON'],
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            );
        }
    }

    /**
     * @return array{0: string, 1: int}
     */
    protected static function consumeString(string $json, int $start): array
    {
        $length = strlen($json);
        $i = $start + 1;
        $escaped = false;

        while ($i < $length) {
            $char = $json[$i];

            if ($escaped) {
                $escaped = false;
                $i++;
                continue;
            }

            if ($char === '\\') {
                $escaped = true;
                $i++;
                continue;
            }

            if ($char === '"') {
                $i++;
                break;
            }

            $i++;
        }

        return [substr($json, $start, $i - $start), $i];
    }

    /**
     * @return array{0: string|null, 1: int}
     */
    protected static function consumeNumber(string $json, int $start): array
    {
        $remaining = substr($json, $start);

        if (! preg_match('/^-?(?:0|[1-9]\d*)(?:\.\d+)?(?:[eE][+\-]?\d+)?/', $remaining, $matches)) {
            return [null, $start];
        }

        $token = $matches[0];

        return [$token, $start + strlen($token)];
    }

    protected static function startsWithKeyword(string $json, int $offset, string $keyword): bool
    {
        $slice = substr($json, $offset, strlen($keyword));

        if ($slice !== $keyword) {
            return false;
        }

        $next = substr($json, $offset + strlen($keyword), 1);

        return $next === '' || ! ctype_alpha($next);
    }
}
