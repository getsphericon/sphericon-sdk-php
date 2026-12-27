<?php

namespace Sphericon\Generated\Connections\Item\ImportStreams\Item\SyncRuns;

/**
 * List the Sync runs of a stream, newest first: its imports and its reconciliations (ADR 0350). A run is removed 30 days after it finished. A stream of customers also takes `contacts:import` and a stream of Events `events:write`.
*/
class SyncRunsRequestBuilderGetQueryParameters 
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
     * Instantiates a new SyncRunsRequestBuilderGetQueryParameters and sets the default values.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
    */
    public function __construct(?int $page = null, ?int $pageSize = null) {
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
