<?php

namespace Sphericon\Generated\Connections\Item\WarehouseFeed\SyncRuns;

use Sphericon\Generated\Models\WarehouseFeedTableName;

/**
 * List the loads of one table, newest first. A run is removed 30 days after it finished.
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
     * @var WarehouseFeedTableName|null $table The table that was loaded.
    */
    public ?WarehouseFeedTableName $table = null;
    
    /**
     * Instantiates a new SyncRunsRequestBuilderGetQueryParameters and sets the default values.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
     * @param WarehouseFeedTableName|null $table The table that was loaded.
    */
    public function __construct(?int $page = null, ?int $pageSize = null, ?WarehouseFeedTableName $table = null) {
        $this->page = $page;
        $this->pageSize = $pageSize;
        $this->table = $table;
    }

}
