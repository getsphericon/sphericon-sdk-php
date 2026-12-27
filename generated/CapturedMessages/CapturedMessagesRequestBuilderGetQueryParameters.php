<?php

namespace Sphericon\Generated\CapturedMessages;

/**
 * List the Captured messages, newest first, without their content (read one for it)
*/
class CapturedMessagesRequestBuilderGetQueryParameters 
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
     * Instantiates a new CapturedMessagesRequestBuilderGetQueryParameters and sets the default values.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
    */
    public function __construct(?int $page = null, ?int $pageSize = null) {
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
