<?php

declare(strict_types=1);

namespace Pixel\AccessibilityBundle\Controller\Admin;

use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\View\ViewHandlerInterface;
use HandcraftedInTheAlps\RestRoutingBundle\Controller\Annotations\RouteResource;
use HandcraftedInTheAlps\RestRoutingBundle\Routing\ClassResourceInterface;
use Pixel\AccessibilityBundle\Entity\Declaration;
use Sulu\Component\Rest\AbstractRestController;
use Sulu\Component\Security\SecuredControllerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @RouteResource("accessibility-declaration")
 */
class DeclarationController extends AbstractRestController implements ClassResourceInterface, SecuredControllerInterface
{
    private const DEFAULT_RGAA_VERSION = "4.1.2";

    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager, ViewHandlerInterface $viewHandler, ?TokenStorageInterface $tokenStorage = null)
    {
        $this->entityManager = $entityManager;
        parent::__construct($viewHandler, $tokenStorage);
    }

    public function getAction(): Response
    {
        $declaration = $this->entityManager->getRepository(Declaration::class)->findOneBy([])
            ?? (new Declaration())->setRgaaVersion(self::DEFAULT_RGAA_VERSION);

        return $this->handleView($this->view($declaration));
    }

    public function putAction(Request $request): Response
    {
        $declaration = $this->entityManager->getRepository(Declaration::class)->findOneBy([]);

        if (! $declaration) {
            $declaration = new Declaration();
            $this->entityManager->persist($declaration);
        }
        $this->mapDataToEntity($request->request->all(), $declaration);
        $this->entityManager->flush();

        return $this->handleView($this->view($declaration));
    }

    /**
     * @param array<string, mixed> $data
     */
    private function mapDataToEntity(array $data, Declaration $declaration): void
    {
        $declaration->setEntityName($data['entityName'] ?? null);
        $declaration->setWebsiteUrl($data['websiteUrl'] ?? null);
        $declaration->setMultiYearPlanUrl($data['multiYearPlanUrl'] ?? null);
        $declaration->setRgaaVersion($data['rgaaVersion'] ?? null);
        $declaration->setComplianceRate(isset($data['complianceRate']) && $data['complianceRate'] !== "" ? (float) $data['complianceRate'] : null);
        $declaration->setAuditDate($this->toDate($data['auditDate'] ?? null));
        $declaration->setAuditor($data['auditor'] ?? null);
        $declaration->setTechnologies($data['technologies'] ?? null);
        $declaration->setNonCompliantContents($data['nonCompliantContents'] ?? null);
        $declaration->setDisproportionateBurden($data['disproportionateBurden'] ?? null);
        $declaration->setExemptContents($data['exemptContents'] ?? null);
        $declaration->setContactEmail($data['contactEmail'] ?? null);
        $declaration->setContactFormUrl($data['contactFormUrl'] ?? null);
        $declaration->setDeclarationDate($this->toDate($data['declarationDate'] ?? null));
    }

    private function toDate(mixed $value): ?\DateTimeImmutable
    {
        return is_string($value) && $value !== "" ? new \DateTimeImmutable($value) : null;
    }

    public function getSecurityContext(): string
    {
        return Declaration::SECURITY_CONTEXT;
    }
}
