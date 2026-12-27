<?php

namespace Sphericon\Generated\Automations;

/**
 * List Automations, a page at a time, each without its versions, which the get answers
*/
class AutomationsRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $archived true lists the archived automations instead of the kept ones; the default hides them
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
     * Instantiates a new AutomationsRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $archived true lists the archived automations instead of the kept ones; the default hides them
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
    */
    public function __construct(?bool $archived = null, ?int $page = null, ?int $pageSize = null) {
        $this->archived = $archived;
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
