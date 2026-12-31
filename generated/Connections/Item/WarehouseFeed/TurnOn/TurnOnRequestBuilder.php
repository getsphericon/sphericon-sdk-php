<?php

namespace Sphericon\Generated\Connections\Item\WarehouseFeed\TurnOn;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Models\TurnOnWarehouseFeedInput;
use Sphericon\Generated\Models\WarehouseFeed;

/**
 * Builds and executes requests for operations under /connections/{connectionId}/warehouse-feed/turn-on
*/
class TurnOnRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new TurnOnRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/connections/{connectionId}/warehouse-feed/turn-on');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Turn the Warehouse feed on and answer at once; poll the feed for its progress. The whole history goes first. The database is checked before: one that holds a table of the same name the feed did not make is refused with `409` and left as it is. A feed that was turned off loads everything once more into its own tables, without what was deleted here meanwhile. After about a month that is no longer known, and it starts over in new ones, which needs room for a second copy.
     * @param TurnOnWarehouseFeedInput $body The request body
     * @param TurnOnRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WarehouseFeed|null>
     * @throws Exception
    */
    public function post(TurnOnWarehouseFeedInput $body, ?TurnOnRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [WarehouseFeed::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Turn the Warehouse feed on and answer at once; poll the feed for its progress. The whole history goes first. The database is checked before: one that holds a table of the same name the feed did not make is refused with `409` and left as it is. A feed that was turned off loads everything once more into its own tables, without what was deleted here meanwhile. After about a month that is no longer known, and it starts over in new ones, which needs room for a second copy.
     * @param TurnOnWarehouseFeedInput $body The request body
     * @param TurnOnRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(TurnOnWarehouseFeedInput $body, ?TurnOnRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return TurnOnRequestBuilder
    */
    public function withUrl(string $rawUrl): TurnOnRequestBuilder {
        return new TurnOnRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
