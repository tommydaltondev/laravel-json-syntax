# Laravel JSON Viewer for Blade

A small JSON-only syntax highlighter for Laravel using:

- PHP tokenization
- an anonymous Blade component
- Tailwind-compatible CSS
- no JavaScript dependency

---

## Included files

Copy these files into the matching locations in your Laravel app:

- `app/Support/JsonHighlighter.php`
- `resources/views/components/json-viewer.blade.php`
- `resources/css/json-viewer.css`
- `app/helpers.php` *(optional helper function)*

---

## 1) Add the PHP highlighter class

Place this file here:

```text
app/Support/JsonHighlighter.php
```

Purpose:

- accepts arrays, objects, or JSON strings
- pretty-prints valid JSON
- wraps keys, strings, numbers, booleans, nulls, and punctuation in CSS classes
- safely escapes content before rendering

---

## 2) Add the anonymous Blade component

Place this file here:

```text
resources/views/components/json-viewer.blade.php
```

Because it is inside `resources/views/components`, Laravel will auto-register it as:

```blade
<x-json-viewer />
```

No manual component registration is required.

---

## 3) Add the CSS

Place this file here:

```text
resources/css/json-viewer.css
```

Then import it from your main Vite CSS entry.

Most Laravel apps use:

```text
resources/css/app.css
```

Add this near the top or bottom of `resources/css/app.css`:

```css
@import './json-viewer.css';
```

If you prefer, you can also paste the contents of `json-viewer.css` directly into `resources/css/app.css`.

---

## 4) Optional helper function

If you want to call the formatter manually outside the component, copy this file to:

```text
app/helpers.php
```

Then add it to Composer autoload in `composer.json`:

```json
{
  "autoload": {
    "files": [
      "app/helpers.php"
    ]
  }
}
```

Then run:

```bash
composer dump-autoload
```

This gives you a global helper:

```php
highlight_json($value)
```

This step is optional. The Blade component works without it.

---

## 5) Rebuild frontend assets

After adding the CSS import, rebuild your assets:

```bash
npm run dev
```

or for production:

```bash
npm run build
```

---

## 6) How to use in Blade templates

### Basic usage

```blade
<x-json-viewer :value="$payload" />
```

### Light theme

```blade
<x-json-viewer :value="$payload" theme="light" />
```

### Wrapped lines instead of horizontal scroll

```blade
<x-json-viewer :value="$payload" :wrap="true" />
```

### Add custom classes

```blade
<x-json-viewer :value="$payload" class="mt-4 shadow-sm" />
```

### Render a JSON string

```blade
<x-json-viewer :value="$jsonString" />
```

---

## 7) Example controller

```php
public function show()
{
    $payload = [
        'id' => 42,
        'name' => 'Tommy',
        'active' => true,
        'score' => 98.5,
        'meta' => [
            'role' => 'admin',
            'tags' => ['laravel', 'blade', 'json'],
            'deleted_at' => null,
        ],
    ];

    return view('example', compact('payload'));
}
```

Example Blade template:

```blade
<x-json-viewer :value="$payload" class="mt-6" />
```

---

## 8) Using the optional helper in Blade

If you enabled `app/helpers.php`, you can render manually like this:

```blade
<pre class="json-viewer json-viewer--dark"><code>{!! highlight_json($payload) !!}</code></pre>
```

This is useful if you do not want to use the component in a specific template.

---

## 9) Where to apply this in Laravel templates

Use the component anywhere you currently output JSON in Blade, for example:

### In a normal page view

```blade
<x-json-viewer :value="$responseBody" />
```

### In an admin/debug view

```blade
<div class="mt-4">
    <h2 class="text-lg font-semibold">API Payload</h2>
    <x-json-viewer :value="$payload" class="mt-2" />
</div>
```

### Inside a loop

```blade
@foreach ($records as $record)
    <x-json-viewer :value="$record->raw_json" class="mb-4" />
@endforeach
```

### In a modal or drawer

```blade
<div class="max-h-[70vh] overflow-y-auto">
    <x-json-viewer :value="$auditLog" :wrap="true" />
</div>
```

---

## 10) Notes

- Valid JSON strings are normalized and pretty-printed automatically.
- Arrays and objects are converted to pretty JSON automatically.
- Invalid JSON strings are still escaped safely and rendered as plain text.
- This is intentionally JSON-only. It does not support JavaScript, PHP, HTML, or general-purpose syntax highlighting.

---

## 11) Troubleshooting

### Component not found

Make sure the file is exactly here:

```text
resources/views/components/json-viewer.blade.php
```

### Styles not showing

Make sure `resources/css/json-viewer.css` is imported into your Vite CSS entry:

```css
@import './json-viewer.css';
```

Then run:

```bash
npm run dev
```

### Helper function not found

Make sure you added `app/helpers.php` to Composer autoload and ran:

```bash
composer dump-autoload
```

---

## 12) Quick install summary

1. Copy `JsonHighlighter.php` to `app/Support/`
2. Copy `json-viewer.blade.php` to `resources/views/components/`
3. Copy `json-viewer.css` to `resources/css/`
4. Import `json-viewer.css` from `resources/css/app.css`
5. Rebuild assets with `npm run dev`
6. Use:

```blade
<x-json-viewer :value="$payload" />
```

