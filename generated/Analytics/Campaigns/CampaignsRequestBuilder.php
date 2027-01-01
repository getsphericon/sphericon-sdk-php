<?php

namespace Sphericon\Generated\Analytics\Campaigns;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\CampaignReport;
use Sphericon\Generated\Models\ProblemDetails;

/**
 * Builds and executes requests for operations under /analytics/campaigns
*/
class CampaignsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new CampaignsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/analytics/campaigns{?from,page,pageSize,to}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Read what each campaign cost and brought over a period, the last 30 days without dates. An Orderbelongs to the last source before it that is not direct, within the Ad window. This is another rulethan that of `attributedRevenue`, the credit of messages: an Order may stand in both, so never addthe two up. Never add up amounts of two currencies.
     * @param CampaignsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CampaignReport|null>
     * @throws Exception
    */
    public function get(?CampaignsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CampaignReport::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Read what each campaign cost and brought over a period, the last 30 days without dates. An Orderbelongs to the last source before it that is not direct, within the Ad window. This is another rulethan that of `attributedRevenue`, the credit of messages: an Order may stand in both, so never addthe two up. Never add up amounts of two currencies.
     * @param CampaignsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?CampaignsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return CampaignsRequestBuilder
    */
    public function withUrl(string $rawUrl): CampaignsRequestBuilder {
        return new CampaignsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
