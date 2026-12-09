<h1 align="center">
Accessiblity for Sulu
</h1>
<div align="center">
A Sulu Bundle for manage accessibility for a website

[![Minimum PHP Version](https://img.shields.io/badge/php-%3E%3D%208.2-green)](https://php.net/)
[![Minimum Sulu Version](https://img.shields.io/badge/sulu-%3E%3D%202.6-green)](https://symfony.com)
[![GitHub release](https://img.shields.io/github/v/release/Pixel-Open/sulu-plausiblebundle)](https://github.com/Pixel-Open/sulu-plausiblebundle/releases)
[![Quality Gate Status](https://sonarcloud.io/api/project_badges/measure?project=Pixel-Open_sulu-plausiblebundle&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=Pixel-Open_sulu-plausiblebundle)

</div>

## 🚀 Installation

1. Install the bundle with composer
```bash
composer require pixelopen/sulu-accessibilitybundle
```

## 🏳️ Translations

The bundle includes full translation support:

### Supported Languages
- **English** (`admin.en.json`)
- **French** (`admin.fr.json`)

### Adding New Languages
To add support for additional languages, create new translation files:
```
src/Resources/translations/admin.{locale}.json
```
## ♿ Simplified accessibility statement

The bundle provides a simplified accessibility statement (RGAA), editable in the admin under
**Settings > Accessibility statement**. Only mandatory and essential information is asked:
entity, website URL, RGAA version, audit results, non-accessible content, contact and establishment date.
The compliance status is computed from the compliance rate (100 % = fully, ≥ 50 % = partially, otherwise non-compliant).

Add the routes to your project:

```yaml
# config/routes_admin.yaml
accessibility.declaration_api:
  type: rest
  prefix: /admin/api
  resource: pixel_accessibility.declaration_route_controller
  name_prefix: accessibility.

# config/routes_website.yaml
accessibility_declaration:
  resource: "@AccessibilityBundle/Resources/config/routing_website.yaml"
```

One route is generated per webspace locale (`accessibility_declaration.fr`, `accessibility_declaration.en`...),
prefixed with the portal localization and with a translated slug (`/fr/declaration-accessibilite`,
`/en/accessibility-statement`). On a single-language website, the prefix is empty (`/declaration-accessibilite`).
The slug comes from the `accessibility_declaration.slug` translation key (`messages` domain): override it in
your project's `translations/` folder to change it, then clear the cache. Generate the URL with
`path('accessibility_declaration')`: Symfony picks the route matching the current locale.

The page renders `@Accessibility/declaration.html.twig`, which extends `base.html.twig`.
Override it in `templates/bundles/AccessibilityBundle/declaration.html.twig` if needed.

To display "Accessibility: <compliance status>" (e.g. in the footer), use the Twig function below.
It links to the statement page once a statement is saved, otherwise it only displays the label.

```twig
{{ accessibility_declaration_link() }}
{{ accessibility_declaration_link('text-white underline') }} {# optional CSS class #}
```
