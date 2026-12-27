<?php

namespace Sphericon\Generated\EngagementTrackingConsents;

/**
 * List the Engagement tracking consents that are recorded, a page at a time. The list has no address filter: an address is looked up with `POST /destination-lookups`.
*/
class EngagementTrackingConsentsRequestBuilderGetQueryParameters 
{
    /**
     * @var int|null $page From 1; a page past the last one is empty
    */
    public ?int $page = null;
    
    /**
     * @var int|null $pageSize Most items on the page
    */
    public ?int $pageSize = null;
    
    /**
     * Instantiates a new EngagementTrackingConsentsRequestBuilderGetQueryParameters and sets the default values.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
    */
    public function __construct(?int $page = null, ?int $pageSize = null) {
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
