<?php

namespace Sphericon\Generated\AdSpend;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\AdSpend\Batch\BatchRequestBuilder;
use Sphericon\Generated\AdSpend\Item\WithAdSpendItemRequestBuilder;
use Sphericon\Generated\Models\AdSpendPage;
use Sphericon\Generated\Models\ProblemDetails;

/**
 * Builds and executes requests for operations under /ad-spend
*/
class AdSpendRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The batch property
    */
    public function batch(): BatchRequestBuilder {
        return new BatchRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Sphericon/Generated.adSpend.item collection
     * @param string $adSpendId Unique identifier: it stays when the row is sent again
     * @return WithAdSpendItemRequestBuilder
    */
    public function byAdSpendId(string $adSpendId): WithAdSpendItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['adSpendId'] = $adSpendId;
        return new WithAdSpendItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new AdSpendRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/ad-spend{?from,page,pageSize,to}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * List what advertising campaigns spent, a row for a campaign and a day, the latest day first
     * @param AdSpendRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AdSpendPage|null>
     * @throws Exception
    */
    public function get(?AdSpendRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [AdSpendPage::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * List what advertising campaigns spent, a row for a campaign and a day, the latest day first
     * @param AdSpendRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AdSpendRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return AdSpendRequestBuilder
    */
    public function withUrl(string $rawUrl): AdSpendRequestBuilder {
        return new AdSpendRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
