<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Domain\Model;

use Doctrine\ORM\Mapping as ORM;
use TYPO3\CMS\Extbase\Domain\Model\FrontendUser;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class Member extends AbstractEntity
{
    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'members')]
    protected ?Project $project = null;

    protected ?FrontendUser $feUser = null;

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

    public function getFeUser(): ?FrontendUser
    {
        return $this->feUser;
    }

    public function setFeUser(?FrontendUser $feUser): void
    {
        $this->feUser = $feUser;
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
