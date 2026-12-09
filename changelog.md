# Changelog

## 2.7.1 (09/12/2026)

+ Add `accessibility_declaration_link()` Twig function displaying the compliance status, linked to the statement page
+ Localize the statement page: one route per webspace locale with a translated slug (`accessibility_declaration.slug`)
+ Update readme: the statement route is now imported from `@AccessibilityBundle/Resources/config/routing_website.yaml`

## 2.7.0 (08/12/2026)

+ Add simplified accessibility statement (RGAA): admin form under Settings, website page and translations
+ Compute compliance status from the compliance rate
+ Update readme with statement routes
- Fix PHPStan errors and code style

## 2.6.1 (02/10/2026)

+ Allow Symfony 7.4
- Fix TreeBuilder for configuration for Symfony 7.4

## 2.6.0 (07/07/2025)

+ First release