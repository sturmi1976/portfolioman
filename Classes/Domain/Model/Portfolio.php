<?php

declare(strict_types=1);

namespace Lanius\Portfolioman\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\CMS\Extbase\Attribute\ORM\Transient;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use Lanius\Portfolioman\Domain\Model\Category;

final class Portfolio extends AbstractEntity
{
    protected string $title = '';
    protected string $shortDescription = '';
    protected string $seoTitle = '';

    protected string $metaDescription = '';
    protected string $metaKeywords = '';
    protected bool $robots = false;

    /**
     * @var int
     */
    protected int $crdate = 0;

    /**
     * @var int
     */
    protected int $tstamp = 0;

    /**
     * @var ObjectStorage<FileReference>
     */
    protected ObjectStorage $images;

    /**
     * @var ObjectStorage<Category>
     */
    protected ObjectStorage $categories;

    protected bool $hasDetailPage = false;

    #[Transient]
    protected array $contentElements = [];


    public function __construct()
    {
        $this->initializeObject();
    }

    /**
     * Wichtig für Extbase Reconstitution
     */
    public function initializeObject(): void
    {
        $this->images ??= new ObjectStorage();
        $this->categories ??= new ObjectStorage();
    }


    protected string $slug = '';

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }



    public function getMetaDescription(): string
    {
        return $this->metaDescription;
    }

    public function setMetaDescription(string $metaDescription): void
    {
        $this->metaDescription = $metaDescription;
    }


    public function getMetaKeywords(): string
    {
        return $this->metaKeywords;
    }

    public function setMetaKeywords(string $metaKeywords): void
    {
        $this->metaKeywords = $metaKeywords;
    }

    public function isRobots(): bool
    {
        return $this->robots;
    }

    public function setRobots(bool $robots): void
    {
        $this->robots = $robots;
    }


    public function getCrdate(): int
    {
        return $this->crdate;
    }

    public function setCrdate(int $crdate): void
    {
        $this->crdate = $crdate;
    }

    public function getTstamp(): int
    {
        return $this->tstamp;
    }

    public function setTstamp(int $tstamp): void
    {
        $this->tstamp = $tstamp;
    }


    protected string $shuffleGroups = '';

    public function getShuffleGroups(): string
    {
        $groups = [];

        foreach ($this->getCategories() as $category) {
            $groups[] = 'group_' . (string)$category->getUid();
        }

        return json_encode($groups);
    }

    public function setShuffleGroups(string $groups): void
    {
        $this->shuffleGroups = $groups;
    }


    public function getHasDetailPage(): bool
    {
        return $this->hasDetailPage;
    }

    /* =========================
       Images
    ========================= */

    public function getImages(): ObjectStorage
    {
        return $this->images;
    }

    public function setImages(ObjectStorage $images): void
    {
        $this->images = $images;
    }


    /* =========================
       Categories
    ========================= */

    public function getCategories(): ObjectStorage
    {
        return $this->categories;
    }

    public function setCategories(ObjectStorage $categories): void
    {
        $this->categories = $categories;
    }


    /* =========================
       Content Elements
    ========================= */

    public function setContentElements(array $contentElements): void
    {
        $this->contentElements = $contentElements;
    }

    public function getContentElements(): array
    {
        return $this->contentElements;
    }


    /* =========================
       Simple Fields
    ========================= */

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getShortDescription(): string
    {
        return $this->shortDescription;
    }

    public function setShortDescription(string $shortDescription): void
    {
        $this->shortDescription = $shortDescription;
    }

    public function getSeoTitle(): string
    {
        return $this->seoTitle;
    }

    public function setSeoTitle(string $seoTitle): void
    {
        $this->seoTitle = $seoTitle;
    }
}
