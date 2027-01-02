<?php

namespace Sphericon\Generated\AdSpendLoads;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\AdSpendLoads\Item\WithAdSpendLoadItemRequestBuilder;
use Sphericon\Generated\Models\AdSpendLoadPage;
use Sphericon\Generated\Models\ProblemDetails;

/**
 * Builds and executes requests for operations under /ad-spend-loads
*/
class AdSpendLoadsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Sphericon/Generated.adSpendLoads.item collection
     * @param string $adSpendLoadId Unique identifier
     * @return WithAdSpendLoadItemRequestBuilder
    */
    public function byAdSpendLoadId(string $adSpendLoadId): WithAdSpendLoadItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['adSpendLoadId'] = $adSpendLoadId;
        return new WithAdSpendLoadItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new AdSpendLoadsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/ad-spend-loads{?page,pageSize}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * List the CSV files of ad spend that members loaded, the latest first
     * @param AdSpendLoadsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AdSpendLoadPage|null>
     * @throws Exception
    */
    public function get(?AdSpendLoadsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [AdSpendLoadPage::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * List the CSV files of ad spend that members loaded, the latest first
     * @param AdSpendLoadsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AdSpendLoadsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return AdSpendLoadsRequestBuilder
    */
    public function withUrl(string $rawUrl): AdSpendLoadsRequestBuilder {
        return new AdSpendLoadsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
