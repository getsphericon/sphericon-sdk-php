<?php

namespace Sphericon\Generated\AdSpendLoads;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AdSpendLoadsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AdSpendLoadsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AdSpendLoadsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AdSpendLoadsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AdSpendLoadsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AdSpendLoadsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AdSpendLoadsRequestBuilderGetQueryParameters.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
     * @return AdSpendLoadsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?int $page = null, ?int $pageSize = null): AdSpendLoadsRequestBuilderGetQueryParameters {
        return new AdSpendLoadsRequestBuilderGetQueryParameters($page, $pageSize);
    }

}
