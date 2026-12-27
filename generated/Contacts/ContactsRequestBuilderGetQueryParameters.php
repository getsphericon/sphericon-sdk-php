<?php

namespace Sphericon\Generated\Contacts;

use DateTime;

/**
 * List Contacts, a page at a time
*/
class ContactsRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $createdAfter Only the Contacts created at or after this time
    */
    public ?DateTime $createdAfter = null;
    
    /**
     * @var int|null $page The number of the page, from 1: 1 when absent. A page past the last one is empty
    */
    public ?int $page = null;
    
    /**
     * @var int|null $pageSize Most items on the page: 25 when absent, at most 100; a larger size is refused
    */
    public ?int $pageSize = null;
    
    /**
     * @var string|null $segmentId Only the Contacts this Segment matches now, for a token that has `segments:read` too. An unknown Segment answers 404
    */
    public ?string $segmentId = null;
    
    /**
     * @var string|null $tag Only the Contacts that carry the Tag of this name, whatever its case
    */
    public ?string $tag = null;
    
    /**
     * @var DateTime|null $updatedAfter Only the Contacts whose `updatedAt` is at or after this time
    */
    public ?DateTime $updatedAfter = null;
    
    /**
     * Instantiates a new ContactsRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $createdAfter Only the Contacts created at or after this time
     * @param int|null $page The number of the page, from 1: 1 when absent. A page past the last one is empty
     * @param int|null $pageSize Most items on the page: 25 when absent, at most 100; a larger size is refused
     * @param string|null $segmentId Only the Contacts this Segment matches now, for a token that has `segments:read` too. An unknown Segment answers 404
     * @param string|null $tag Only the Contacts that carry the Tag of this name, whatever its case
     * @param DateTime|null $updatedAfter Only the Contacts whose `updatedAt` is at or after this time
    */
    public function __construct(?DateTime $createdAfter = null, ?int $page = null, ?int $pageSize = null, ?string $segmentId = null, ?string $tag = null, ?DateTime $updatedAfter = null) {
        $this->createdAfter = $createdAfter;
        $this->page = $page;
        $this->pageSize = $pageSize;
        $this->segmentId = $segmentId;
        $this->tag = $tag;
        $this->updatedAfter = $updatedAfter;
    }

}
