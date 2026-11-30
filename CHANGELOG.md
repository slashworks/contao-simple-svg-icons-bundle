# Changelog

## 3.2.0

Requires Contao 5.3 or 5.7 (LTS) and PHP 8.1+ (Contao 5.7: PHP 8.3+).

### Breaking changes
- The svg4everybody polyfill (for Internet Explorer) has been removed. The sprite icons now use `<use href="…">` instead of `xlink:href`.
- Sprite icons without a title are rendered with `aria-hidden="true" focusable="false"`. Icons with a title get `role="img"`, `aria-label` and a `<title>` element.
- Invalid values for `class`, `id`, `width` and `height` are ignored instead of being written to the HTML.
- The `parseTemplate` hook for `ce_hyperlink` has been removed. In Contao 5 the link title is a separate field, so the workaround is no longer needed.

### Changes
- The insert tag is registered with `#[AsInsertTag('svg')]` instead of the deprecated `replaceInsertTags` hook.
- New Contao 5 bundle structure (`AbstractBundle`, `config/`, `contao/`, `public/`). The public path `bundles/contaosimplesvgicons/` is unchanged.
- New services `SvgSpriteRepository`, `SpriteIconRenderer` and `InlineSvgRenderer`. Each sprite file is parsed only once per request.
- `SimpleSvgIcons` is deprecated and will be removed in 4.0.
- Symbols inside `<defs>` and `<title>` child elements are supported.
- The theme field only accepts SVG files; English translations have been added.
- The back end CSS is added via an event listener instead of in `config.php`.

### Fixes
- The `height` parameter was rendered as `width` attribute for sprite icons.
- XSS via the `class` and `id` parameters.
- Fatal error when a selected sprite file was deleted from the file manager.
- Inline SVGs without a defined size were resized anyway (imagine-svg 1.x API).
- File paths are resolved relative to the project directory instead of the current working directory.
- The label of the theme field referenced `tl_content`.
