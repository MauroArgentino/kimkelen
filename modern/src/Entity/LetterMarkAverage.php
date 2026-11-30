<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'letter_mark_average')]
class LetterMarkAverage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'letter_mark_1', type: Types::INTEGER, nullable: false)]
    private int $letterMark1;

    #[ORM\Column(name: 'letter_mark_2', type: Types::INTEGER, nullable: false)]
    private int $letterMark2;

    #[ORM\Column(name: 'letter_mark_3', type: Types::INTEGER, nullable: false)]
    private int $letterMark3;

    #[ORM\Column(name: 'letter_mark_average', type: Types::INTEGER, nullable: false)]
    private int $letterMarkAverage;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getLetterMark1(): int
    {
        return $this->letterMark1;
    }

    public function setLetterMark1(int $letterMark1): static
    {
        $this->letterMark1 = $letterMark1;

        return $this;
    }

    public function getLetterMark2(): int
    {
        return $this->letterMark2;
    }

    public function setLetterMark2(int $letterMark2): static
    {
        $this->letterMark2 = $letterMark2;

        return $this;
    }

    public function getLetterMark3(): int
    {
        return $this->letterMark3;
    }

    public function setLetterMark3(int $letterMark3): static
    {
        $this->letterMark3 = $letterMark3;

        return $this;
    }

    public function getLetterMarkAverage(): int
    {
        return $this->letterMarkAverage;
    }

    public function setLetterMarkAverage(int $letterMarkAverage): static
    {
        $this->letterMarkAverage = $letterMarkAverage;

        return $this;
    }
}
