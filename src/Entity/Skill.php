<?php

namespace App\Entity;

use App\Repository\SkillRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: SkillRepository::class)]
class Skill
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $skill = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $goalHours = null;

    #[ORM\ManyToOne(inversedBy: 'skills')]
    private ?User $user = null;

    #[ORM\Column]
    private ?bool $isActive = null;

    /**
     * @var Collection<int, SkillLog>
     */
    #[ORM\OneToMany(targetEntity: SkillLog::class, mappedBy: 'skill')]
    private Collection $skillLogs;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(options: ['default' => 0])]
    private ?int $progress = 0;

    public function __construct()
    {
        $this->skillLogs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSkill(): ?string
    {
        return $this->skill;
    }

    public function setSkill(string $skill): static
    {
        $this->skill = $skill;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getGoalHours(): ?int
    {
        return $this->goalHours;
    }

    public function setGoalHours(int $goalHours): static
    {
        $this->goalHours = $goalHours;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * @return Collection<int, SkillLog>
     */
    public function getSkillLogs(): Collection
    {
        return $this->skillLogs;
    }

    public function addSkillLog(SkillLog $skillLog): static
    {
        if (!$this->skillLogs->contains($skillLog)) {
            $this->skillLogs->add($skillLog);
            $skillLog->setSkill($this);
        }

        return $this;
    }

    public function removeSkillLog(SkillLog $skillLog): static
    {
        if ($this->skillLogs->removeElement($skillLog)) {
            // set the owning side to null (unless already changed)
            if ($skillLog->getSkill() === $this) {
                $skillLog->setSkill(null);
            }
        }

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getProgress(): int
    {
        return $this->progress;
    }

    public function setProgress(int $progress): static
    {
        $this->progress = $progress;

        return $this;
    }
}
