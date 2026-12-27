<?php

namespace Sphericon\Generated\Segments;

/**
 * List Segments, a page at a time, each without its condition, which the get answers
*/
class SegmentsRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $archived true lists the archived resources instead of the kept ones; the default hides them
    */
    public ?bool $archived = null;
    
    /**
     * @var int|null $page From 1; a page past the last one is empty
    */
    public ?int $page = null;
    
    /**
     * @var int|null $pageSize Most items on the page
    */
    public ?int $pageSize = null;
    
    /**
     * Instantiates a new SegmentsRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $archived true lists the archived resources instead of the kept ones; the default hides them
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
    */
    public function __construct(?bool $archived = null, ?int $page = null, ?int $pageSize = null) {
        $this->archived = $archived;
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
