<?php

namespace Sphericon\Generated\AdSpend;

use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * List what advertising campaigns spent, a row for a campaign and a day, the latest day first
*/
class AdSpendRequestBuilderGetQueryParameters 
{
    /**
     * @var Date|null $from The first day to list
    */
    public ?Date $from = null;
    
    /**
     * @var int|null $page From 1; a page past the last one is empty
    */
    public ?int $page = null;
    
    /**
     * @var int|null $pageSize Most items on the page
    */
    public ?int $pageSize = null;
    
    /**
     * @var Date|null $to The last day to list
    */
    public ?Date $to = null;
    
    /**
     * Instantiates a new AdSpendRequestBuilderGetQueryParameters and sets the default values.
     * @param Date|null $from The first day to list
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
     * @param Date|null $to The last day to list
    */
    public function __construct(?Date $from = null, ?int $page = null, ?int $pageSize = null, ?Date $to = null) {
        $this->from = $from;
        $this->page = $page;
        $this->pageSize = $pageSize;
        $this->to = $to;
    }

}
