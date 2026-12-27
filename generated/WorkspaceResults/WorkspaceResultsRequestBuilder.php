<?php

namespace Sphericon\Generated\WorkspaceResults;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\CreateWorkspaceResultInput;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Models\WorkspaceResultList;
use Sphericon\Generated\Models\WorkspaceResultResource;
use Sphericon\Generated\WorkspaceResults\Item\WithResultItemRequestBuilder;
use Sphericon\Generated\WorkspaceResults\Reorder\ReorderRequestBuilder;
use Sphericon\Generated\WorkspaceResults\Suggestions\SuggestionsRequestBuilder;

/**
 * Builds and executes requests for operations under /workspace-results
*/
class WorkspaceResultsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The reorder property
    */
    public function reorder(): ReorderRequestBuilder {
        return new ReorderRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The suggestions property
    */
    public function suggestions(): SuggestionsRequestBuilder {
        return new SuggestionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Sphericon/Generated.workspaceResults.item collection
     * @param string $resultId Unique identifier
     * @return WithResultItemRequestBuilder
    */
    public function byResultId(string $resultId): WithResultItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['resultId'] = $resultId;
        return new WithResultItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new WorkspaceResultsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/workspace-results');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * List the Workspace's Results list: every Result, in its order, in one answer
     * @param WorkspaceResultsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WorkspaceResultList|null>
     * @throws Exception
    */
    public function get(?WorkspaceResultsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [WorkspaceResultList::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Add a Result to the end of the Results list. Past Events are counted in the background: figures are partial while `counting` is not null. Refused with 409 when the list already holds 20 Results (`invalid_state`) or one of the name, and with 400 when the matcher cannot be a Result's
     * @param CreateWorkspaceResultInput $body Request body for adding a Result, which goes after the others
     * @param WorkspaceResultsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WorkspaceResultResource|null>
     * @throws Exception
    */
    public function post(CreateWorkspaceResultInput $body, ?WorkspaceResultsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [WorkspaceResultResource::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * List the Workspace's Results list: every Result, in its order, in one answer
     * @param WorkspaceResultsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?WorkspaceResultsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Add a Result to the end of the Results list. Past Events are counted in the background: figures are partial while `counting` is not null. Refused with 409 when the list already holds 20 Results (`invalid_state`) or one of the name, and with 400 when the matcher cannot be a Result's
     * @param CreateWorkspaceResultInput $body Request body for adding a Result, which goes after the others
     * @param WorkspaceResultsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CreateWorkspaceResultInput $body, ?WorkspaceResultsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return WorkspaceResultsRequestBuilder
    */
    public function withUrl(string $rawUrl): WorkspaceResultsRequestBuilder {
        return new WorkspaceResultsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
