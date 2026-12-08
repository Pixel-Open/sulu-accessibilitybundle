<?php

declare(strict_types=1);

namespace Pixel\AccessibilityBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Sulu\Component\Persistence\Model\AuditableInterface;
use Sulu\Component\Persistence\Model\AuditableTrait;

/**
 * Simplified accessibility declaration (RGAA): only mandatory and essential information.
 */
#[ORM\Entity]
#[ORM\Table(name: "accessibility_declaration")]
#[Serializer\ExclusionPolicy("all")]
class Declaration implements AuditableInterface
{
    use AuditableTrait;

    public const RESOURCE_KEY = "accessibility_declaration";

    public const FORM_KEY = "accessibility_declaration";

    public const SECURITY_CONTEXT = "accessibility_settings.declaration";

    public const STATUS_TOTAL = "total";

    public const STATUS_PARTIAL = "partial";

    public const STATUS_NONE = "none";

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    #[Serializer\Expose]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    #[Serializer\Expose]
    private ?string $entityName = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    #[Serializer\Expose]
    private ?string $websiteUrl = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    #[Serializer\Expose]
    private ?string $multiYearPlanUrl = null;

    #[ORM\Column(type: "string", length: 20, nullable: true)]
    #[Serializer\Expose]
    private ?string $rgaaVersion = null;

    #[ORM\Column(type: "float", nullable: true)]
    #[Serializer\Expose]
    private ?float $complianceRate = null;

    #[ORM\Column(type: "date_immutable", nullable: true)]
    #[Serializer\Expose]
    private ?\DateTimeImmutable $auditDate = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    #[Serializer\Expose]
    private ?string $auditor = null;

    #[ORM\Column(type: "text", nullable: true)]
    #[Serializer\Expose]
    private ?string $technologies = null;

    #[ORM\Column(type: "text", nullable: true)]
    #[Serializer\Expose]
    private ?string $nonCompliantContents = null;

    #[ORM\Column(type: "text", nullable: true)]
    #[Serializer\Expose]
    private ?string $disproportionateBurden = null;

    #[ORM\Column(type: "text", nullable: true)]
    #[Serializer\Expose]
    private ?string $exemptContents = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    #[Serializer\Expose]
    private ?string $contactEmail = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    #[Serializer\Expose]
    private ?string $contactFormUrl = null;

    #[ORM\Column(type: "date_immutable", nullable: true)]
    #[Serializer\Expose]
    private ?\DateTimeImmutable $declarationDate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEntityName(): ?string
    {
        return $this->entityName;
    }

    public function setEntityName(?string $entityName): self
    {
        $this->entityName = $entityName;

        return $this;
    }

    public function getWebsiteUrl(): ?string
    {
        return $this->websiteUrl;
    }

    public function setWebsiteUrl(?string $websiteUrl): self
    {
        $this->websiteUrl = $websiteUrl;

        return $this;
    }

    public function getMultiYearPlanUrl(): ?string
    {
        return $this->multiYearPlanUrl;
    }

    public function setMultiYearPlanUrl(?string $multiYearPlanUrl): self
    {
        $this->multiYearPlanUrl = $multiYearPlanUrl;

        return $this;
    }

    public function getRgaaVersion(): ?string
    {
        return $this->rgaaVersion;
    }

    public function setRgaaVersion(?string $rgaaVersion): self
    {
        $this->rgaaVersion = $rgaaVersion;

        return $this;
    }

    public function getComplianceRate(): ?float
    {
        return $this->complianceRate;
    }

    public function setComplianceRate(?float $complianceRate): self
    {
        $this->complianceRate = $complianceRate;

        return $this;
    }

    public function getAuditDate(): ?\DateTimeImmutable
    {
        return $this->auditDate;
    }

    public function setAuditDate(?\DateTimeImmutable $auditDate): self
    {
        $this->auditDate = $auditDate;

        return $this;
    }

    public function getAuditor(): ?string
    {
        return $this->auditor;
    }

    public function setAuditor(?string $auditor): self
    {
        $this->auditor = $auditor;

        return $this;
    }

    public function getTechnologies(): ?string
    {
        return $this->technologies;
    }

    public function setTechnologies(?string $technologies): self
    {
        $this->technologies = $technologies;

        return $this;
    }

    public function getNonCompliantContents(): ?string
    {
        return $this->nonCompliantContents;
    }

    public function setNonCompliantContents(?string $nonCompliantContents): self
    {
        $this->nonCompliantContents = $nonCompliantContents;

        return $this;
    }

    public function getDisproportionateBurden(): ?string
    {
        return $this->disproportionateBurden;
    }

    public function setDisproportionateBurden(?string $disproportionateBurden): self
    {
        $this->disproportionateBurden = $disproportionateBurden;

        return $this;
    }

    public function getExemptContents(): ?string
    {
        return $this->exemptContents;
    }

    public function setExemptContents(?string $exemptContents): self
    {
        $this->exemptContents = $exemptContents;

        return $this;
    }

    public function getContactEmail(): ?string
    {
        return $this->contactEmail;
    }

    public function setContactEmail(?string $contactEmail): self
    {
        $this->contactEmail = $contactEmail;

        return $this;
    }

    public function getContactFormUrl(): ?string
    {
        return $this->contactFormUrl;
    }

    public function setContactFormUrl(?string $contactFormUrl): self
    {
        $this->contactFormUrl = $contactFormUrl;

        return $this;
    }

    public function getDeclarationDate(): ?\DateTimeImmutable
    {
        return $this->declarationDate;
    }

    public function setDeclarationDate(?\DateTimeImmutable $declarationDate): self
    {
        $this->declarationDate = $declarationDate;

        return $this;
    }

    public function hasAudit(): bool
    {
        return $this->complianceRate !== null && $this->auditDate !== null;
    }

    /**
     * Compliance status as defined by the RGAA: total at 100 %, partial from 50 %,
     * none below 50 % or when no audit has been carried out.
     */
    public function getComplianceStatus(): string
    {
        if (! $this->hasAudit()) {
            return self::STATUS_NONE;
        }

        if ($this->complianceRate >= 100) {
            return self::STATUS_TOTAL;
        }

        return $this->complianceRate >= 50 ? self::STATUS_PARTIAL : self::STATUS_NONE;
    }
}
