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

    protected string $socialYoutube = '';

    protected string $socialFacebook = '';

    protected string $socialInstagram = '';

    protected string $socialLinkedin = '';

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

    /**
     * Initialen für Avatar-Platzhalter (z. B. "MM"), falls kein Portrait hinterlegt ist.
     */
    public function getInitials(): string
    {
        $first = mb_substr(trim($this->firstName), 0, 1);
        $last = mb_substr(trim($this->lastName), 0, 1);
        $initials = mb_strtoupper($first . $last);
        return $initials !== '' ? $initials : '?';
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

    public function getSocialYoutube(): string
    {
        return $this->socialYoutube;
    }

    public function setSocialYoutube(string $socialYoutube): void
    {
        $this->socialYoutube = $socialYoutube;
    }

    public function getSocialFacebook(): string
    {
        return $this->socialFacebook;
    }

    public function setSocialFacebook(string $socialFacebook): void
    {
        $this->socialFacebook = $socialFacebook;
    }

    public function getSocialInstagram(): string
    {
        return $this->socialInstagram;
    }

    public function setSocialInstagram(string $socialInstagram): void
    {
        $this->socialInstagram = $socialInstagram;
    }

    public function getSocialLinkedin(): string
    {
        return $this->socialLinkedin;
    }

    public function setSocialLinkedin(string $socialLinkedin): void
    {
        $this->socialLinkedin = $socialLinkedin;
    }
}
