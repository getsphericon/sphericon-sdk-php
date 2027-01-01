<?php

namespace Sphericon\Generated\Analytics\Campaigns;

use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Read what each campaign cost and brought over a period, the last 30 days without dates. An Orderbelongs to the last source before it that is not direct, within the Ad window. This is another rulethan that of `attributedRevenue`, the credit of messages: an Order may stand in both, so never addthe two up. Never add up amounts of two currencies.
*/
class CampaignsRequestBuilderGetQueryParameters 
{
    /**
     * @var Date|null $from The first Report day, a date in the Workspace time zone. Without it, the 30 days that end on `to`.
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
     * @var Date|null $to The last Report day, included, at most 366 days from `from`. Not after today, and today without it.
    */
    public ?Date $to = null;
    
    /**
     * Instantiates a new CampaignsRequestBuilderGetQueryParameters and sets the default values.
     * @param Date|null $from The first Report day, a date in the Workspace time zone. Without it, the 30 days that end on `to`.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
     * @param Date|null $to The last Report day, included, at most 366 days from `from`. Not after today, and today without it.
    */
    public function __construct(?Date $from = null, ?int $page = null, ?int $pageSize = null, ?Date $to = null) {
        $this->from = $from;
        $this->page = $page;
        $this->pageSize = $pageSize;
        $this->to = $to;
    }

}
