<?php

namespace Sphericon\Generated\Connections\Item\WarehouseFeed;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Connections\Item\WarehouseFeed\Load\LoadRequestBuilder;
use Sphericon\Generated\Connections\Item\WarehouseFeed\Pause\PauseRequestBuilder;
use Sphericon\Generated\Connections\Item\WarehouseFeed\Resume\ResumeRequestBuilder;
use Sphericon\Generated\Connections\Item\WarehouseFeed\StartOver\StartOverRequestBuilder;
use Sphericon\Generated\Connections\Item\WarehouseFeed\SyncRuns\SyncRunsRequestBuilder;
use Sphericon\Generated\Connections\Item\WarehouseFeed\TurnOff\TurnOffRequestBuilder;
use Sphericon\Generated\Connections\Item\WarehouseFeed\TurnOn\TurnOnRequestBuilder;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Models\UpdateWarehouseFeedInput;
use Sphericon\Generated\Models\WarehouseFeed;

/**
 * Builds and executes requests for operations under /connections/{connectionId}/warehouse-feed
*/
class WarehouseFeedRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The load property
    */
    public function load(): LoadRequestBuilder {
        return new LoadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pause property
    */
    public function pause(): PauseRequestBuilder {
        return new PauseRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The resume property
    */
    public function resume(): ResumeRequestBuilder {
        return new ResumeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The startOver property
    */
    public function startOver(): StartOverRequestBuilder {
        return new StartOverRequestBuilder($this->pathParameters, $this->requestAdapter);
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
     * Instantiates a new WarehouseFeedRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/connections/{connectionId}/warehouse-feed');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Read the state of the Connection's Warehouse feed.
     * @param WarehouseFeedRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WarehouseFeed|null>
     * @throws Exception
    */
    public function get(?WarehouseFeedRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [WarehouseFeed::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Change how often the tables are loaded.
     * @param UpdateWarehouseFeedInput $body The request body
     * @param WarehouseFeedRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WarehouseFeed|null>
     * @throws Exception
    */
    public function patch(UpdateWarehouseFeedInput $body, ?WarehouseFeedRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [WarehouseFeed::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Read the state of the Connection's Warehouse feed.
     * @param WarehouseFeedRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?WarehouseFeedRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Change how often the tables are loaded.
     * @param UpdateWarehouseFeedInput $body The request body
     * @param WarehouseFeedRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(UpdateWarehouseFeedInput $body, ?WarehouseFeedRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PATCH;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/merge-patch+json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return WarehouseFeedRequestBuilder
    */
    public function withUrl(string $rawUrl): WarehouseFeedRequestBuilder {
        return new WarehouseFeedRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
