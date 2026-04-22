@php
    $theme = $theme ?? 'dark';
    $wrap = filter_var($wrap ?? false, FILTER_VALIDATE_BOOLEAN);
    $themeClass = $theme === 'light' ? 'json-viewer--light' : 'json-viewer--dark';
    $highlighted = \App\Support\JsonHighlighter::render($value ?? null);
@endphp

<pre {{ $attributes->class([
    'json-viewer',
    $themeClass,
    'whitespace-pre-wrap break-words' => $wrap,
    'whitespace-pre overflow-x-auto' => ! $wrap,
]) }}><code>{!! $highlighted !!}</code></pre>
