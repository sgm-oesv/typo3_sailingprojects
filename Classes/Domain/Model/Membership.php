<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Domain\Model;

use Doctrine\ORM\Mapping as ORM;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * Relationsdatensatz: verbindet ein Projekt mit einem Project Member (Person)
 * und trägt die Zusatzdaten (Spitzname im Projekt, Zeitraum, Projektaufgabe).
 */
class Membership extends AbstractEntity
{
    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'memberships')]
    protected ?Project $project = null;

    #[ORM\ManyToOne(targetEntity: Member::class)]
    protected ?Member $member = null;

    protected string $nickname = '';

    protected ?FileReference $portrait = null;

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

    public function getMember(): ?Member
    {
        return $this->member;
    }

    public function setMember(?Member $member): void
    {
        $this->member = $member;
    }

    public function getNickname(): string
    {
        return $this->nickname;
    }

    public function setNickname(string $nickname): void
    {
        $this->nickname = $nickname;
    }

    public function getPortrait(): ?FileReference
    {
        return $this->portrait;
    }

    public function setPortrait(?FileReference $portrait): void
    {
        $this->portrait = $portrait;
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
