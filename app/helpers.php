<?php

use App\Support\JsonHighlighter;

if (! function_exists('highlight_json')) {
    function highlight_json(mixed $value): string
    {
        return JsonHighlighter::render($value);
    }
}
