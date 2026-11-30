<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'sanction_type')]
class SanctionType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 255, nullable: false)]
    private string $name;

    #[ORM\Column(name: 'considered_in_report_card', type: Types::BOOLEAN, nullable: true, options: ['default' => true])]
    private ?bool $consideredInReportCard = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getConsideredInReportCard(): ?bool
    {
        return $this->consideredInReportCard;
    }

    public function setConsideredInReportCard(?bool $consideredInReportCard): static
    {
        $this->consideredInReportCard = $consideredInReportCard;

        return $this;
    }
}
