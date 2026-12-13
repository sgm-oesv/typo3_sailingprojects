<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Domain\Model;

use Doctrine\ORM\Mapping as ORM;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class Member extends AbstractEntity
{
    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'members')]
    protected ?Project $project = null;

    protected string $firstName = '';

    protected string $lastName = '';

    protected string $nickname = '';

    protected string $oesvId = '';

    protected string $worldSailingId = '';

    protected ?\DateTimeImmutable $startDate = null;

    protected ?\DateTimeImmutable $endDate = null;

    protected string $tasks = '';

    public function getProject(): ?Project
    {
        return $this->project;
    }

    public function setProject(?Project $project): void
    {
        $this->project = $project;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function getNickname(): string
    {
        return $this->nickname;
    }

    public function setNickname(string $nickname): void
    {
        $this->nickname = $nickname;
    }

    public function getOesvId(): string
    {
        return $this->oesvId;
    }

    public function setOesvId(string $oesvId): void
    {
        $this->oesvId = $oesvId;
    }

    public function getWorldSailingId(): string
    {
        return $this->worldSailingId;
    }

    public function setWorldSailingId(string $worldSailingId): void
    {
        $this->worldSailingId = $worldSailingId;
    }

    public function getStartDate(): ?\DateTimeImmutable
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTimeImmutable $startDate): void
    {
        $this->startDate = $startDate;
    }

    public function getEndDate(): ?\DateTimeImmutable
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTimeImmutable $endDate): void
    {
        $this->endDate = $endDate;
    }

    public function getTasks(): string
    {
        return $this->tasks;
    }

    public function setTasks(string $tasks): void
    {
        $this->tasks = $tasks;
    }
}
