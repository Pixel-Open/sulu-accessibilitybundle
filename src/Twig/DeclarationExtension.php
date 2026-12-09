<?php

declare(strict_types=1);

namespace Pixel\AccessibilityBundle\Twig;

use Doctrine\ORM\EntityManagerInterface;
use Pixel\AccessibilityBundle\Entity\Declaration;
use Twig\Environment;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class DeclarationExtension extends AbstractExtension
{
    private EntityManagerInterface $entityManager;

    private Environment $twig;

    public function __construct(EntityManagerInterface $entityManager, Environment $twig)
    {
        $this->entityManager = $entityManager;
        $this->twig = $twig;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction("accessibility_declaration_link", $this->getDeclarationLink(...), [
                'is_safe' => ['html'],
            ]),
        ];
    }

    /**
     * Displays "Accessibility: <compliance status>", linked to the declaration page when one is saved.
     */
    public function getDeclarationLink(?string $class = null): string
    {
        $declaration = $this->entityManager->getRepository(Declaration::class)->findOneBy([]);

        return $this->twig->render("@Accessibility/twig/accessibility_declaration_link.html.twig", [
            // Without declaration, the status is computed the same way (no audit = non-compliant)
            'status' => ($declaration ?? new Declaration())->getComplianceStatus(),
            'hasDeclaration' => $declaration !== null,
            'class' => $class,
        ]);
    }
}
