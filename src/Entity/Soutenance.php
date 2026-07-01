<?php

namespace App\Entity;

use App\Repository\SoutenanceRepository;
use DateTimeInterface;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SoutenanceRepository::class)]
#[Assert\Callback('validateJuryDistinct')]
class Soutenance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La description est obligatoire.')]
    private ?string $description = null;

    #[ORM\OneToOne(inversedBy: 'soutenance', targetEntity: Etudiant::class)]
    #[ORM\JoinColumn(nullable: false, unique: true)]
    #[Assert\NotNull(message: "L'étudiant est obligatoire.")]
    private ?Etudiant $etudiant = null;

    #[ORM\ManyToOne(targetEntity: Enseignant::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Le président du jury est obligatoire.')]
    private ?Enseignant $president = null;

    #[ORM\ManyToOne(targetEntity: Enseignant::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Le rapporteur est obligatoire.')]
    private ?Enseignant $rapporteur = null;

    #[ORM\ManyToOne(targetEntity: Enseignant::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: "L'examinateur est obligatoire.")]
    private ?Enseignant $examinateur = null;

    #[ORM\ManyToOne(targetEntity: Salle::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'La salle est obligatoire.')]
    private ?Salle $salle = null;

    #[ORM\Column(type: 'date_immutable')]
    #[Assert\NotNull(message: 'La date est obligatoire.')]
    private ?DateTimeInterface $date = null;

    #[ORM\Column(type: 'time_immutable')]
    #[Assert\NotNull(message: "L'heure est obligatoire.")]
    private ?DateTimeInterface $heure = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getEtudiant(): ?Etudiant
    {
        return $this->etudiant;
    }

    public function setEtudiant(?Etudiant $etudiant): static
    {
        $this->etudiant = $etudiant;

        return $this;
    }

    public function getPresident(): ?Enseignant
    {
        return $this->president;
    }

    public function setPresident(?Enseignant $president): static
    {
        $this->president = $president;

        return $this;
    }

    public function getRapporteur(): ?Enseignant
    {
        return $this->rapporteur;
    }

    public function setRapporteur(?Enseignant $rapporteur): static
    {
        $this->rapporteur = $rapporteur;

        return $this;
    }

    public function getExaminateur(): ?Enseignant
    {
        return $this->examinateur;
    }

    public function setExaminateur(?Enseignant $examinateur): static
    {
        $this->examinateur = $examinateur;

        return $this;
    }

    public function getSalle(): ?Salle
    {
        return $this->salle;
    }

    public function setSalle(?Salle $salle): static
    {
        $this->salle = $salle;

        return $this;
    }

    public function getDate(): ?DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(DateTimeInterface $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getHeure(): ?DateTimeInterface
    {
        return $this->heure;
    }

    public function setHeure(DateTimeInterface $heure): static
    {
        $this->heure = $heure;

        return $this;
    }

    /**
     * Retourne les 3 membres du jury (président, rapporteur, examinateur).
     *
     * @return Enseignant[]
     */
    public function getJury(): array
    {
        return array_filter([$this->president, $this->rapporteur, $this->examinateur]);
    }

    public function membreDuJury(Enseignant $enseignant): bool
    {
        foreach ($this->getJury() as $membre) {
            if ($membre->getId() === $enseignant->getId()) {
                return true;
            }
        }

        return false;
    }

    public function validateJuryDistinct(ExecutionContextInterface $context): void
    {
        if (null === $this->president || null === $this->rapporteur || null === $this->examinateur) {
            return;
        }

        $ids = [$this->president->getId(), $this->rapporteur->getId(), $this->examinateur->getId()];

        if (count($ids) !== count(array_unique($ids))) {
            $context->buildViolation('Le président, le rapporteur et l\'examinateur doivent être trois enseignants différents.')
                ->atPath('president')
                ->addViolation();
        }
    }
}
