<?php

namespace Sphericon\Generated\Unsubscribes;

/**
 * List the Unsubscribes that stand, a page at a time. The list has no address filter: an address is looked up with `POST /destination-lookups`.
*/
class UnsubscribesRequestBuilderGetQueryParameters 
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
     * Instantiates a new UnsubscribesRequestBuilderGetQueryParameters and sets the default values.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
    */
    public function __construct(?int $page = null, ?int $pageSize = null) {
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
