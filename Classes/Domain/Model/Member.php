<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * Person (Teammember) – reiner Personendatensatz ohne Projektbezug.
 * Der Projektbezug wird über Membership-Datensätze hergestellt.
 */
class Member extends AbstractEntity
{
    protected string $firstName = '';

    protected string $lastName = '';

    protected string $oesvId = '';

    protected string $worldSailingId = '';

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
}
