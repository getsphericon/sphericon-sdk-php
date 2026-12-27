<?php

namespace Sphericon\Generated\CustomFields;

/**
 * List the workspace's custom field definitions, ascending by id, a page at a time
*/
class CustomFieldsRequestBuilderGetQueryParameters 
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
     * Instantiates a new CustomFieldsRequestBuilderGetQueryParameters and sets the default values.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
    */
    public function __construct(?int $page = null, ?int $pageSize = null) {
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
