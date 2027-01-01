<?php

namespace Sphericon\Generated\AdSpend\Batch;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Models\UpsertAdSpendInput;
use Sphericon\Generated\Models\UpsertAdSpendResult;

/**
 * Builds and executes requests for operations under /ad-spend/batch
*/
class BatchRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new BatchRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/ad-spend/batch');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Keep what advertising campaigns spent, up to 1000 rows of a campaign and a day. A row you sendagain replaces the one before, so send the last days again whenever the platform corrects them. Aday the platform no longer reports is sent as a row that spent `0`. A Connection that reads the samecampaigns and days deletes your rows when a member chose so, and else both are added up.A row that breaks this schema, such as negative `clicks` or a too long `campaignId`, refuses thewhole request. A row refused for another reason does not stop the others. Two rows of one request for the same account,campaign and day are both refused: add up what they spent first.
     * @param UpsertAdSpendInput $body Request body for keeping ad spend in batch
     * @param BatchRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<UpsertAdSpendResult|null>
     * @throws Exception
    */
    public function post(UpsertAdSpendInput $body, ?BatchRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [UpsertAdSpendResult::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Keep what advertising campaigns spent, up to 1000 rows of a campaign and a day. A row you sendagain replaces the one before, so send the last days again whenever the platform corrects them. Aday the platform no longer reports is sent as a row that spent `0`. A Connection that reads the samecampaigns and days deletes your rows when a member chose so, and else both are added up.A row that breaks this schema, such as negative `clicks` or a too long `campaignId`, refuses thewhole request. A row refused for another reason does not stop the others. Two rows of one request for the same account,campaign and day are both refused: add up what they spent first.
     * @param UpsertAdSpendInput $body Request body for keeping ad spend in batch
     * @param BatchRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(UpsertAdSpendInput $body, ?BatchRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return BatchRequestBuilder
    */
    public function withUrl(string $rawUrl): BatchRequestBuilder {
        return new BatchRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
