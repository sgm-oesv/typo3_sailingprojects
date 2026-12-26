<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Domain\Model;

use Doctrine\ORM\Mapping as ORM;
use TYPO3\CMS\Extbase\Domain\Model\Category;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

class Project extends AbstractEntity
{
    public const AREA_INLAND = 0;
    public const AREA_BIGBOAT_OFFSHORE = 1;
    public const AREA_BIGBOAT_INSHORE = 2;
    public const AREA_SHARED_BOAT = 3;
    public const AREA_NATIONAL_TEAM = 4;
    public const AREA_YOUTH_NATIONAL_TEAM = 5;
    public const AREA_YOUTH_TEAM = 6;

    protected string $title = '';
    protected string $slug = '';
    protected string $shortDescription = '';
    protected ?string $description = null;
    protected ?\DateTimeImmutable $startDate = null;
    protected ?\DateTimeImmutable $endDate = null;
    protected int $area = self::AREA_INLAND;
    protected int $sorting = 0;
    protected bool $featured = false;
    protected int $maxPersons = 0;
    protected string $contact = '';
    protected string $submitterNote = '';
    protected ?FileReference $logo = null;
    protected ?FileReference $titleImage = null;
    protected ?FileReference $headerImage = null;
    protected string $videoUrl = '';
    protected string $website = '';
    protected string $trackingUrl = '';
    protected string $homeBase = '';
    protected string $boatName = '';
    protected string $boatType = '';
    protected ?string $boatDescription = null;
    protected string $socialYoutube = '';
    protected string $socialFacebook = '';
    protected string $socialInstagram = '';
    protected string $socialLinkedin = '';
    protected bool $hidden = false;
    protected int $frontendUser = 0;
    /**
     * @var ObjectStorage<Membership>
     */
    #[ORM\OneToMany(targetEntity: Membership::class, mappedBy: 'project', cascade: ['persist', 'remove'])]
    protected ObjectStorage $members;

    /**
     * @var ObjectStorage<Result>
     */
    #[ORM\OneToMany(targetEntity: Result::class, mappedBy: 'project', cascade: ['persist', 'remove'])]
    protected ObjectStorage $results;

    /**
     * @var ObjectStorage<FileReference>
     */
    protected ObjectStorage $sponsors;

    /**
     * @var ObjectStorage<FileReference>
     */
    protected ObjectStorage $gallery;

    /**
     * @var ObjectStorage<FileReference>
     */
    protected ObjectStorage $boatGallery;

    /**
     * @var ObjectStorage<Member>
     */
    #[ORM\ManyToMany(targetEntity: Member::class)]
    #[ORM\JoinTable(name: 'tx_sailingprojects_domain_model_project_leaders_mm')]
    protected ObjectStorage $leaders;

    /**
     * @var ObjectStorage<Category>
     */
    #[ORM\ManyToMany(targetEntity: Category::class)]
    #[ORM\JoinTable(name: 'tx_sailingprojects_domain_model_project_category_mm')]
    protected ObjectStorage $categories;

    /**
     * @var ObjectStorage<Project>
     */
    #[ORM\ManyToMany(targetEntity: self::class)]
    #[ORM\JoinTable(name: 'tx_sailingprojects_domain_model_project_similar_projects_mm')]
    protected ObjectStorage $similarProjects;

    public function __construct()
    {
        $this->members = new ObjectStorage();
        $this->results = new ObjectStorage();
        $this->leaders = new ObjectStorage();
        $this->similarProjects = new ObjectStorage();
        $this->sponsors = new ObjectStorage();
        $this->gallery = new ObjectStorage();
        $this->boatGallery = new ObjectStorage();
        $this->categories = new ObjectStorage();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function getShortDescription(): string
    {
        return $this->shortDescription;
    }

    public function setShortDescription(string $shortDescription): void
    {
        $this->shortDescription = $shortDescription;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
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

    public function getSorting(): int
    {
        return $this->sorting;
    }

    public function setSorting(int $sorting): void
    {
        $this->sorting = $sorting;
    }

    public function getArea(): int
    {
        return $this->area;
    }

    public function setArea(int $area): void
    {
        $this->area = $area;
    }

    public function isFeatured(): bool
    {
        return $this->featured;
    }

    public function setFeatured(bool $featured): void
    {
        $this->featured = $featured;
    }

    public function getLogo(): ?FileReference
    {
        return $this->logo;
    }

    public function setLogo(?FileReference $logo): void
    {
        $this->logo = $logo;
    }

    public function getTitleImage(): ?FileReference
    {
        return $this->titleImage;
    }

    public function setTitleImage(?FileReference $titleImage): void
    {
        $this->titleImage = $titleImage;
    }

    public function getHeaderImage(): ?FileReference
    {
        return $this->headerImage;
    }

    public function setHeaderImage(?FileReference $headerImage): void
    {
        $this->headerImage = $headerImage;
    }

    public function getMaxPersons(): int
    {
        return $this->maxPersons;
    }

    public function setMaxPersons(int $maxPersons): void
    {
        $this->maxPersons = $maxPersons;
    }

    public function getContact(): string
    {
        return $this->contact;
    }

    public function setContact(string $contact): void
    {
        $this->contact = $contact;
    }

    public function getSubmitterNote(): string
    {
        return $this->submitterNote;
    }

    public function setSubmitterNote(string $submitterNote): void
    {
        $this->submitterNote = $submitterNote;
    }

    public function getVideoUrl(): string
    {
        return $this->videoUrl;
    }

    public function setVideoUrl(string $videoUrl): void
    {
        $this->videoUrl = $videoUrl;
    }

    public function getWebsite(): string
    {
        return $this->website;
    }

    public function setWebsite(string $website): void
    {
        $this->website = $website;
    }

    public function getTrackingUrl(): string
    {
        return $this->trackingUrl;
    }

    public function setTrackingUrl(string $trackingUrl): void
    {
        $this->trackingUrl = $trackingUrl;
    }

    public function getHomeBase(): string
    {
        return $this->homeBase;
    }

    public function setHomeBase(string $homeBase): void
    {
        $this->homeBase = $homeBase;
    }

    public function getBoatName(): string
    {
        return $this->boatName;
    }

    public function setBoatName(string $boatName): void
    {
        $this->boatName = $boatName;
    }

    public function getBoatType(): string
    {
        return $this->boatType;
    }

    public function setBoatType(string $boatType): void
    {
        $this->boatType = $boatType;
    }

    public function getBoatDescription(): ?string
    {
        return $this->boatDescription;
    }

    public function setBoatDescription(?string $boatDescription): void
    {
        $this->boatDescription = $boatDescription;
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

    public function isHidden(): bool
    {
        return $this->hidden;
    }

    public function setHidden(bool $hidden): void
    {
        $this->hidden = $hidden;
    }

    public function getFrontendUser(): int
    {
        return $this->frontendUser;
    }

    public function setFrontendUser(int $frontendUser): void
    {
        $this->frontendUser = $frontendUser;
    }

    /**
     * @return ObjectStorage<Member>
     */
    public function getLeaders(): ObjectStorage
    {
        return $this->leaders ??= new ObjectStorage();
    }

    public function addLeader(Member $leader): void
    {
        $this->leaders->attach($leader);
    }

    public function removeLeader(Member $leader): void
    {
        $this->leaders->detach($leader);
    }

    /**
     * @return ObjectStorage<Membership>
     */
    public function getMembers(): ObjectStorage
    {
        return $this->members ??= new ObjectStorage();
    }

    public function addMember(Membership $membership): void
    {
        $membership->setProject($this);
        $this->members->attach($membership);
    }

    public function removeMember(Membership $membership): void
    {
        $this->members->detach($membership);
    }

    /**
     * @return ObjectStorage<Result>
     */
    public function getResults(): ObjectStorage
    {
        return $this->results ??= new ObjectStorage();
    }

    public function addResult(Result $result): void
    {
        $result->setProject($this);
        $this->results->attach($result);
    }

    public function removeResult(Result $result): void
    {
        $this->results->detach($result);
    }

    /**
     * @return ObjectStorage<FileReference>
     */
    public function getSponsors(): ObjectStorage
    {
        return $this->sponsors ??= new ObjectStorage();
    }

    /**
     * @return ObjectStorage<FileReference>
     */
    public function getGallery(): ObjectStorage
    {
        return $this->gallery ??= new ObjectStorage();
    }

    public function addGalleryImage(FileReference $image): void
    {
        $this->gallery->attach($image);
    }

    public function removeGalleryImage(FileReference $image): void
    {
        $this->gallery->detach($image);
    }

    /**
     * @return ObjectStorage<FileReference>
     */
    public function getBoatGallery(): ObjectStorage
    {
        return $this->boatGallery ??= new ObjectStorage();
    }

    public function addBoatGalleryImage(FileReference $image): void
    {
        $this->getBoatGallery()->attach($image);
    }

    public function removeBoatGalleryImage(FileReference $image): void
    {
        $this->getBoatGallery()->detach($image);
    }

    public function addSponsor(FileReference $sponsor): void
    {
        $this->sponsors->attach($sponsor);
    }

    public function removeSponsor(FileReference $sponsor): void
    {
        $this->sponsors->detach($sponsor);
    }

    /**
     * @return ObjectStorage<Category>
     */
    public function getCategories(): ObjectStorage
    {
        return $this->categories ??= new ObjectStorage();
    }

    public function addCategory(Category $category): void
    {
        $this->categories->attach($category);
    }

    public function removeCategory(Category $category): void
    {
        $this->categories->detach($category);
    }

    /**
     * @return ObjectStorage<Project>
     */
    public function getSimilarProjects(): ObjectStorage
    {
        return $this->similarProjects ??= new ObjectStorage();
    }

    /**
     * Eindeutige Personen des Projekts für die Kachel-Anzeige: zuerst die
     * Projektleiter, danach alle Mitglieder – jede Person nur einmal.
     *
     * @return array<int, array{member: Member, portrait: ?FileReference, isLeader: bool}>
     */
    public function getTeamPersons(): array
    {
        $persons = [];
        $seen = [];
        foreach ($this->getLeaders() as $leader) {
            if (!$leader instanceof Member) {
                continue;
            }
            $uid = (int)$leader->getUid();
            if ($uid > 0) {
                if (isset($seen[$uid])) {
                    continue;
                }
                $seen[$uid] = true;
            }
            $portrait = null;
            foreach ($this->getMembers() as $membership) {
                if ($membership->getMember()?->getUid() === $leader->getUid()) {
                    $portrait = $membership->getPortrait();
                    break;
                }
            }
            $persons[] = ['member' => $leader, 'portrait' => $portrait, 'isLeader' => true];
        }
        foreach ($this->getMembers() as $membership) {
            $member = $membership->getMember();
            if (!$member instanceof Member) {
                continue;
            }
            $uid = (int)$member->getUid();
            if ($uid > 0) {
                if (isset($seen[$uid])) {
                    continue;
                }
                $seen[$uid] = true;
            }
            $persons[] = ['member' => $member, 'portrait' => $membership->getPortrait(), 'isLeader' => false];
        }
        return $persons;
    }

    public function addSimilarProject(Project $similarProject): void
    {
        $this->similarProjects->attach($similarProject);
    }

    public function removeSimilarProject(Project $similarProject): void
    {
        $this->similarProjects->detach($similarProject);
    }
}
