<?php

namespace Sphericon\Generated\AdSpend;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;
use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AdSpendRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AdSpendRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AdSpendRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AdSpendRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AdSpendRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AdSpendRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AdSpendRequestBuilderGetQueryParameters.
     * @param Date|null $from The first day to list
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
     * @param Date|null $to The last day to list
     * @return AdSpendRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?Date $from = null, ?int $page = null, ?int $pageSize = null, ?Date $to = null): AdSpendRequestBuilderGetQueryParameters {
        return new AdSpendRequestBuilderGetQueryParameters($from, $page, $pageSize, $to);
    }

}
