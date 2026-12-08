<?php

declare(strict_types=1);

namespace Pixel\AccessibilityBundle\Controller\Website;

use Doctrine\ORM\EntityManagerInterface;
use Pixel\AccessibilityBundle\Entity\Declaration;
use Sulu\Bundle\WebsiteBundle\Resolver\TemplateAttributeResolverInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class DeclarationController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    private TemplateAttributeResolverInterface $templateAttributeResolver;

    private TranslatorInterface $translator;

    public function __construct(EntityManagerInterface $entityManager, TemplateAttributeResolverInterface $templateAttributeResolver, TranslatorInterface $translator)
    {
        $this->entityManager = $entityManager;
        $this->templateAttributeResolver = $templateAttributeResolver;
        $this->translator = $translator;
    }

    #[Route(path: "/declaration-accessibilite", name: "accessibility_declaration")]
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
        ]);

        return $this->render("@Accessibility/declaration.html.twig", $parameters);
    }
}
