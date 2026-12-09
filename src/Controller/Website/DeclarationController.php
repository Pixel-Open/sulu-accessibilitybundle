<?php

declare(strict_types=1);

namespace Pixel\AccessibilityBundle\Controller\Website;

use Doctrine\ORM\EntityManagerInterface;
use Pixel\AccessibilityBundle\Entity\Declaration;
use Pixel\AccessibilityBundle\Routing\DeclarationRouteLoader;
use Sulu\Bundle\WebsiteBundle\Resolver\TemplateAttributeResolverInterface;
use Sulu\Component\Webspace\Analyzer\RequestAnalyzerInterface;
use Sulu\Component\Webspace\Manager\WebspaceManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class DeclarationController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    private TemplateAttributeResolverInterface $templateAttributeResolver;

    private TranslatorInterface $translator;

    private WebspaceManagerInterface $webspaceManager;

    private RequestAnalyzerInterface $requestAnalyzer;

    public function __construct(EntityManagerInterface $entityManager, TemplateAttributeResolverInterface $templateAttributeResolver, TranslatorInterface $translator, WebspaceManagerInterface $webspaceManager, RequestAnalyzerInterface $requestAnalyzer)
    {
        $this->entityManager = $entityManager;
        $this->templateAttributeResolver = $templateAttributeResolver;
        $this->translator = $translator;
        $this->webspaceManager = $webspaceManager;
        $this->requestAnalyzer = $requestAnalyzer;
    }

    public function declaration(): Response
    {
        $declaration = $this->entityManager->getRepository(Declaration::class)->findOneBy([]);

        if (! $declaration) {
            throw $this->createNotFoundException();
        }

        // Provides the Sulu website context (webspace, localizations, ...) needed by the site layout
        $parameters = $this->templateAttributeResolver->resolve([
            'declaration' => $declaration,
            'content' => [
                'title' => $this->translator->trans("accessibility_declaration.title"),
            ],
            'localizations' => $this->getLocalizations(),
        ]);

        return $this->render("@Accessibility/declaration.html.twig", $parameters);
    }

    /**
     * Sulu only replaces the prefix of the current route to build the language switcher URLs:
     * the slug being translated, each URL is generated from the localized route of its locale.
     *
     * @return array<string, array<string, mixed>>
     */
    private function getLocalizations(): array
    {
        $localizations = [];
        $portalKey = $this->requestAnalyzer->getPortal()->getKey();

        foreach ($this->webspaceManager->getPortalInformations() as $portalInformation) {
            $locale = $portalInformation->getLocale();

            if (
                ! $locale
                || $portalInformation->getPortalKey() !== $portalKey
                || $portalInformation->getType() !== RequestAnalyzerInterface::MATCH_TYPE_FULL
            ) {
                continue;
            }

            $localizations[$locale] = [
                'locale' => $locale,
                'url' => $this->generateUrl(DeclarationRouteLoader::ROUTE_NAME, [
                    '_locale' => $locale,
                    'prefix' => (string) $portalInformation->getPrefix(),
                ], UrlGeneratorInterface::ABSOLUTE_URL),
                'alternate' => true,
            ];
        }

        return $localizations;
    }
}
