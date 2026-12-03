<?php
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
#[ORM\Entity]
class Ticket
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank, Assert\Email, Assert\Length(max: 180)]
    public string $author = '';

    #[ORM\Column(length: 250)]
    #[Assert\NotBlank, Assert\Length(min: 20, max: 250)]
    public string $description = '';

    #[ORM\Column]
    public \DateTimeImmutable $openedAt;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $closedAt = null;

    #[ORM\ManyToOne, ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    public ?Category $category = null;

    #[ORM\ManyToOne, ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    public ?Status $status = null;

    #[ORM\ManyToOne]
    public ?Assignee $assignee = null;

    public function __construct()
    {
        $this->openedAt = new \DateTimeImmutable();
    }

    public function updateClosure(): void
    {
        // La date est conservée tant que le ticket reste fermé.
        $this->closedAt = $this->status?->code === 'closed'
            ? ($this->closedAt ?? new \DateTimeImmutable())
            : null;
    }
}
