<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Domain\Model;

use Doctrine\ORM\Mapping as ORM;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * Regattaergebnis eines Projekts.
 */
class Result extends AbstractEntity
{
    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'results')]
    protected ?Project $project = null;

    protected string $eventTitle = '';

    protected string $country = '';

    protected ?\DateTimeImmutable $startDate = null;

    protected ?\DateTimeImmutable $endDate = null;

    protected string $placing = '';

    protected string $participants = '';

    protected string $resultUrl = '';

    protected string $regattaUrl = '';

    protected ?FileReference $resultFile = null;

    protected string $report = '';

    public function getProject(): ?Project
    {
        return $this->project;
    }

    public function setProject(?Project $project): void
    {
        $this->project = $project;
    }

    public function getEventTitle(): string
    {
        return $this->eventTitle;
    }

    public function setEventTitle(string $eventTitle): void
    {
        $this->eventTitle = $eventTitle;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function setCountry(string $country): void
    {
        $this->country = $country;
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

    public function getPlacing(): string
    {
        return $this->placing;
    }

    public function setPlacing(string $placing): void
    {
        $this->placing = $placing;
    }

    public function getParticipants(): string
    {
        return $this->participants;
    }

    public function setParticipants(string $participants): void
    {
        $this->participants = $participants;
    }

    public function getResultUrl(): string
    {
        return $this->resultUrl;
    }

    public function setResultUrl(string $resultUrl): void
    {
        $this->resultUrl = $resultUrl;
    }

    public function getRegattaUrl(): string
    {
        return $this->regattaUrl;
    }

    public function setRegattaUrl(string $regattaUrl): void
    {
        $this->regattaUrl = $regattaUrl;
    }

    public function getResultFile(): ?FileReference
    {
        return $this->resultFile;
    }

    public function setResultFile(?FileReference $resultFile): void
    {
        $this->resultFile = $resultFile;
    }

    public function getReport(): string
    {
        return $this->report;
    }

    public function setReport(string $report): void
    {
        $this->report = $report;
    }
}
