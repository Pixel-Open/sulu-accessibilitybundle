<?php

declare(strict_types=1);

namespace Pixel\AccessibilityBundle\Routing;

use Pixel\AccessibilityBundle\Controller\Website\DeclarationController;
use Sulu\Component\Webspace\Manager\WebspaceManagerInterface;
use Symfony\Component\Config\Loader\Loader;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Creates one localized route per webspace locale ("accessibility_declaration.<locale>"), with a translated slug
 * and restricted to the portal prefixes of this locale (empty prefix on single-language websites).
 * Symfony picks the right one from the current locale when generating "accessibility_declaration".
 */
class DeclarationRouteLoader extends Loader
{
    public const ROUTE_NAME = "accessibility_declaration";

    private const TYPE = "accessibility_declaration";

    private const SLUG_TRANSLATION_KEY = "accessibility_declaration.slug";

    private WebspaceManagerInterface $webspaceManager;

    private TranslatorInterface $translator;

    public function __construct(WebspaceManagerInterface $webspaceManager, TranslatorInterface $translator)
    {
        parent::__construct();
        $this->webspaceManager = $webspaceManager;
        $this->translator = $translator;
    }

    public function load(mixed $resource, ?string $type = null): RouteCollection
    {
        $collection = new RouteCollection();

        foreach ($this->getPrefixesByLocale() as $locale => $prefixes) {
            $slug = $this->translator->trans(self::SLUG_TRANSLATION_KEY, [], null, $locale);

            $collection->add(
                self::ROUTE_NAME . "." . $locale,
                new Route(
                    "/{prefix}" . ltrim($slug, "/"),
                    [
                        '_controller' => DeclarationController::class . "::declaration",
                        '_locale' => $locale,
                        '_canonical_route' => self::ROUTE_NAME,
                    ],
                    [
                        // Same principle as Sulu's PortalLoader: '(^$)?' matches an empty prefix
                        'prefix' => implode("|", array_map(
                            static fn (string $prefix): string => $prefix !== "" ? preg_quote($prefix) : "(^$)?",
                            array_unique($prefixes)
                        )),
                    ]
                )
            );
        }

        return $collection;
    }

    public function supports(mixed $resource, ?string $type = null): bool
    {
        return $type === self::TYPE;
    }

    /**
     * @return array<string, string[]>
     */
    private function getPrefixesByLocale(): array
    {
        $prefixes = [];

        foreach ($this->webspaceManager->getPortalInformations() as $portalInformation) {
            $locale = $portalInformation->getLocale();
            if ($locale) {
                $prefixes[$locale][] = (string) $portalInformation->getPrefix();
            }
        }

        return $prefixes;
    }
}
