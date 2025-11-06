<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ORM\Entity
 * @ORM\HasLifecycleCallbacks()
 */
class Ticket
{
    /**
     * @ORM\Id @ORM\GeneratedValue @ORM\Column(type="integer")
     */
    private ?int $id = null;

    /**
     * Auteur : email du client (saisie publique)
     * @ORM\Column(type="string", length=180)
     * @Assert\NotBlank
     * @Assert\Email
     */
    private ?string $authorEmail = null;

    /**
     * @ORM\Column(type="text")
     * @Assert\NotBlank
     * @Assert\Length(min=20, max=250)
     */
    private ?string $description = null;

    /**
     * @ORM\Column(type="datetime")
     */
    private ?\DateTimeInterface $openedAt = null;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private ?\DateTimeInterface $closedAt = null;

    /**
     * @ORM\ManyToOne(targetEntity="App\Entity\Category")
     * @ORM\JoinColumn(nullable=false)
     */
    private ?Category $category = null;

    /**
     * @ORM\ManyToOne(targetEntity="App\Entity\Status")
     * @ORM\JoinColumn(nullable=false)
     */
    private ?Status $status = null;

    /**
     * responsable : nullable (assigné par admin)
     * @ORM\ManyToOne(targetEntity="App\Entity\User", inversedBy="ticketsAssigned")
     */
    private ?User $responsible = null;

    public function getId(): ?int { return $this->id; }

    public function getAuthorEmail(): ?string { return $this->authorEmail; }
    public function setAuthorEmail(string $email): self { $this->authorEmail = $email; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $desc): self { $this->description = $desc; return $this; }

    public function getOpenedAt(): ?\DateTimeInterface { return $this->openedAt; }
    public function setOpenedAt(\DateTimeInterface $dt): self { $this->openedAt = $dt; return $this; }

    public function getClosedAt(): ?\DateTimeInterface { return $this->closedAt; }
    public function setClosedAt(?\DateTimeInterface $dt): self { $this->closedAt = $dt; return $this; }

    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(Category $c): self { $this->category = $c; return $this; }

    public function getStatus(): ?Status { return $this->status; }
    public function setStatus(Status $s): self { $this->status = $s; return $this; }

    public function getResponsible(): ?User { return $this->responsible; }
    public function setResponsible(?User $u): self { $this->responsible = $u; return $this; }

    /**
     * @ORM\PrePersist
     */
    public function prePersist()
    {
        if ($this->openedAt === null) {
            $this->openedAt = new \DateTimeImmutable();
        }
    }

    public function __toString(): string
    {
        return sprintf('#%d - %s', $this->id, $this->authorEmail);
    }
}
