<?php

namespace App\Entity;

use App\Repository\InterventionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: InterventionRepository::class)]
class Intervention
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 20)]
    private ?string $reference = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: "Le prénom est obligatoire")]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: "Le prénom doit faire au moins {{ limit }} caractères",
        maxMessage: "Le prénom ne peut pas dépasser {{ limit }} caractères"
    )]
    private ?string $clientFirstName = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: "Le nom est obligatoire")]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: "Le nom doit faire au moins {{ limit }} caractères",
        maxMessage: "Le nom ne peut pas dépasser {{ limit }} caractères"
    )]
    private ?string $clientLastName = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "L'adresse est obligatoire")]
    #[Assert\Length(
        min: 5,
        max: 500,
        minMessage: "L'adresse doit faire au moins {{ limit }} caractères",
        maxMessage: "L'adresse ne peut pas dépasser {{ limit }} caractères"
    )]
    private ?string $clientAddress = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: "Le numéro de téléphone est obligatoire")]
    #[Assert\Regex(
        pattern: "/^[0-9]{10}$/",
        message: "Le numéro de téléphone doit contenir 10 chiffres"
    )]
    private ?string $clientPhone = null;

    #[ORM\Column(length: 180, nullable: true)]
    #[Assert\Email(message: "L'email '{{ value }}' n'est pas valide")]
    #[Assert\Length(max: 180)]
    private ?string $clientEmail = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "La description est obligatoire")]
    #[Assert\Length(
        min: 10,
        max: 2000,
        minMessage: "La description doit faire au moins {{ limit }} caractères",
        maxMessage: "La description ne peut pas dépasser {{ limit }} caractères"
    )]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotBlank(message: "La date d'intervention est obligatoire")]
    #[Assert\GreaterThanOrEqual(
        value: "today",
        message: "La date d'intervention doit être ultérieure à aujourd'hui"
    )]
    private ?\DateTimeInterface $interventionDate = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(
        choices: ['en_attente', 'en_cours', 'terminee', 'annulee'],
        message: 'Le statut n\'est pas valide'
    )]
    private ?string $status = 'en_attente';

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: "Le technicien est obligatoire")]
    #[Assert\Length(max: 100)]
    private ?string $technician = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->reference = 'INT-' . strtoupper(substr(uniqid(), -8));
    }

    /**
     * Validation personnalisée pour s'assurer que la date d'intervention est dans le futur
     */
    #[Assert\Callback]
    public function validateInterventionDate(ExecutionContextInterface $context, $payload): void
    {
        if ($this->interventionDate < new \DateTime()) {
            $context->buildViolation('La date d\'intervention doit être dans le futur')
                ->atPath('interventionDate')
                ->addViolation();
        }
    }

    /**
     * Validation pour s'assurer que l'email est fourni si le statut est 'terminee'
     */
    #[Assert\Callback]
    public function validateEmailForCompletedStatus(ExecutionContextInterface $context, $payload): void
    {
        if ($this->status === 'terminee' && empty($this->clientEmail)) {
            $context->buildViolation('Un email est requis pour une intervention terminée')
                ->atPath('clientEmail')
                ->addViolation();
        }
    }

    // Getters and Setters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function getClientFirstName(): ?string
    {
        return $this->clientFirstName;
    }

    public function setClientFirstName(string $clientFirstName): self
    {
        $this->clientFirstName = $clientFirstName;
        return $this;
    }

    public function getClientLastName(): ?string
    {
        return $this->clientLastName;
    }

    public function setClientLastName(string $clientLastName): self
    {
        $this->clientLastName = $clientLastName;
        return $this;
    }

    public function getClientFullName(): string
    {
        return $this->clientFirstName . ' ' . $this->clientLastName;
    }

    public function getClientAddress(): ?string
    {
        return $this->clientAddress;
    }

    public function setClientAddress(string $clientAddress): self
    {
        $this->clientAddress = $clientAddress;
        return $this;
    }

    public function getClientPhone(): ?string
    {
        return $this->clientPhone;
    }

    public function setClientPhone(string $clientPhone): self
    {
        $this->clientPhone = $clientPhone;
        return $this;
    }

    public function getClientEmail(): ?string
    {
        return $this->clientEmail;
    }

    public function setClientEmail(string $clientEmail): self
    {
        $this->clientEmail = $clientEmail;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getInterventionDate(): ?\DateTimeInterface
    {
        return $this->interventionDate;
    }

    public function setInterventionDate(\DateTimeInterface $interventionDate): self
    {
        $this->interventionDate = $interventionDate;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getTechnician(): ?string
    {
        return $this->technician;
    }

    public function setTechnician(string $technician): self
    {
        $this->technician = $technician;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }
}
