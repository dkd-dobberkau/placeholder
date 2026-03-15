# wortfreunde/placeholder

A TYPO3 v13 extension that generates placeholder images locally — no external services needed.

## Features

- **HTTP Endpoint** — `/placeholder/{width}x{height}/{bg}/{text-color}`
- **Fluid ViewHelper** — `<ph:image width="600" height="400" />`
- **Backend Content Element** — Editors can add placeholder images via the TYPO3 backend
- **Multiple formats** — PNG, SVG, WebP
- **GD fallback** — Automatic SVG fallback when GD is not available
- **Zero dependencies** — No database, no FAL, only `typo3/cms-core`

## Installation

```bash
composer require wortfreunde/placeholder
```

## HTTP Endpoint

```
/placeholder/600x400                          → grey 600×400 PNG
/placeholder/600x400/0066cc/ffffff            → blue bg, white text
/placeholder/600x400/0066cc/ffffff?text=Hero  → custom text
/placeholder/600x400?format=svg               → SVG format
/placeholder/600x400?format=webp              → WebP format
```

### Parameters

| Parameter  | Required | Default  | Description                        |
|------------|----------|----------|------------------------------------|
| width      | yes      | —        | Image width in px (1–3000)         |
| height     | yes      | —        | Image height in px (1–3000)        |
| bg         | no       | cccccc   | Background hex color (3 or 6 digit)|
| text-color | no       | 333333   | Text hex color (3 or 6 digit)      |
| text       | no       | WxH      | Custom text (query param)          |
| format     | no       | png      | png, svg, or webp (query param)    |

### Response Headers

- `Content-Type: image/png` (or `image/svg+xml`, `image/webp`)
- `Cache-Control: public, max-age=86400`

### Error Handling

- Dimensions outside 1–3000 → 400 Bad Request (SVG error image)
- Invalid hex color → silently falls back to defaults
- GD missing → automatic SVG fallback

## Fluid ViewHelper

Register the namespace in your Fluid template:

```html
<html xmlns:ph="http://typo3.org/ns/Wortfreunde/Placeholder/ViewHelpers"
      data-namespace-typo3-fluid="true">
```

Usage:

```html
<ph:image width="600" height="400" />
<ph:image width="800" height="300" bg="0066cc" textColor="fff" text="Hero" format="svg" />
```

### Arguments

| Argument  | Type   | Required | Default     | Description       |
|-----------|--------|----------|-------------|-------------------|
| width     | int    | yes      | —           | Image width       |
| height    | int    | yes      | —           | Image height      |
| bg        | string | no       | cccccc      | Background color  |
| textColor | string | no       | 333333      | Text color        |
| text      | string | no       | WxH         | Display text      |
| format    | string | no       | png         | png, svg, webp    |
| alt       | string | no       | Placeholder | Alt text          |
| class     | string | no       | —           | CSS class         |

## Content Element

The extension registers a **Placeholder Image** content element in the TYPO3 backend under *Special Elements*. Editors can configure width, height, colors, text, and format via FlexForm fields.

To enable rendering, add the `wortfreunde/placeholder` site set as a dependency in your site package's `Configuration/Sets/*/config.yaml`:

```yaml
dependencies:
  - typo3/fluid-styled-content
  - wortfreunde/placeholder
```

## Requirements

- TYPO3 v13.4+
- PHP 8.3+
- GD extension (optional — falls back to SVG)

## License

GPL-2.0-or-later
