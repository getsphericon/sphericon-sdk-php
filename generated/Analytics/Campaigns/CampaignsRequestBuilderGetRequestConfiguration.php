<?php

namespace Sphericon\Generated\Analytics\Campaigns;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;
use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CampaignsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CampaignsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CampaignsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CampaignsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CampaignsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CampaignsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CampaignsRequestBuilderGetQueryParameters.
     * @param Date|null $from The first Report day, a date in the Workspace time zone. Without it, the 30 days that end on `to`.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
     * @param Date|null $to The last Report day, included, at most 366 days from `from`. Not after today, and today without it.
     * @return CampaignsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?Date $from = null, ?int $page = null, ?int $pageSize = null, ?Date $to = null): CampaignsRequestBuilderGetQueryParameters {
        return new CampaignsRequestBuilderGetQueryParameters($from, $page, $pageSize, $to);
    }

}
