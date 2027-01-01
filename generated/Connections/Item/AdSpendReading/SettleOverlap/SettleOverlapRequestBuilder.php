<?php

namespace Sphericon\Generated\Connections\Item\AdSpendReading\SettleOverlap;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\AdSpendReading;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Models\SettleAdSpendOverlapInput;

/**
 * Builds and executes requests for operations under /connections/{connectionId}/ad-spend-reading/settle-overlap
*/
class SettleOverlapRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new SettleOverlapRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/connections/{connectionId}/ad-spend-reading/settle-overlap');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Go on with a reading that waits for a choice, and say what becomes of the spend given in the places of `overlap`, now and in later reads. Refused with `409` when none waits, or when other places wait than `places` names: read them again. A paused reading takes the choice too.
     * @param SettleAdSpendOverlapInput $body Request body for settling an overlap of ad spend.
     * @param SettleOverlapRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AdSpendReading|null>
     * @throws Exception
    */
    public function post(SettleAdSpendOverlapInput $body, ?SettleOverlapRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [AdSpendReading::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Go on with a reading that waits for a choice, and say what becomes of the spend given in the places of `overlap`, now and in later reads. Refused with `409` when none waits, or when other places wait than `places` names: read them again. A paused reading takes the choice too.
     * @param SettleAdSpendOverlapInput $body Request body for settling an overlap of ad spend.
     * @param SettleOverlapRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(SettleAdSpendOverlapInput $body, ?SettleOverlapRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return SettleOverlapRequestBuilder
    */
    public function withUrl(string $rawUrl): SettleOverlapRequestBuilder {
        return new SettleOverlapRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
