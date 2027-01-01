<?php

namespace Sphericon\Generated\Connections\Item\AdSpendReading;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Connections\Item\AdSpendReading\Read\ReadRequestBuilder;
use Sphericon\Generated\Connections\Item\AdSpendReading\SettleOverlap\SettleOverlapRequestBuilder;
use Sphericon\Generated\Connections\Item\AdSpendReading\SyncRuns\SyncRunsRequestBuilder;
use Sphericon\Generated\Connections\Item\AdSpendReading\TurnOff\TurnOffRequestBuilder;
use Sphericon\Generated\Connections\Item\AdSpendReading\TurnOn\TurnOnRequestBuilder;
use Sphericon\Generated\Models\AdSpendReading;
use Sphericon\Generated\Models\ProblemDetails;

/**
 * Builds and executes requests for operations under /connections/{connectionId}/ad-spend-reading
*/
class AdSpendReadingRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The read property
    */
    public function read(): ReadRequestBuilder {
        return new ReadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The settleOverlap property
    */
    public function settleOverlap(): SettleOverlapRequestBuilder {
        return new SettleOverlapRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The syncRuns property
    */
    public function syncRuns(): SyncRunsRequestBuilder {
        return new SyncRunsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The turnOff property
    */
    public function turnOff(): TurnOffRequestBuilder {
        return new TurnOffRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The turnOn property
    */
    public function turnOn(): TurnOnRequestBuilder {
        return new TurnOnRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new AdSpendReadingRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/connections/{connectionId}/ad-spend-reading');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Read whether and how the Connection's ad spend is read.
     * @param AdSpendReadingRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AdSpendReading|null>
     * @throws Exception
    */
    public function get(?AdSpendReadingRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [AdSpendReading::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Read whether and how the Connection's ad spend is read.
     * @param AdSpendReadingRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AdSpendReadingRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return AdSpendReadingRequestBuilder
    */
    public function withUrl(string $rawUrl): AdSpendReadingRequestBuilder {
        return new AdSpendReadingRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
