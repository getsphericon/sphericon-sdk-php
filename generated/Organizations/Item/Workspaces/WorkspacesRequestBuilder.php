<?php

namespace Sphericon\Generated\Organizations\Item\Workspaces;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\CreatedOrganizationWorkspace;
use Sphericon\Generated\Models\CreateOrganizationWorkspaceInput;
use Sphericon\Generated\Models\OrganizationWorkspacePage;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Organizations\Item\Workspaces\Item\WithWorkspaceItemRequestBuilder;

/**
 * Builds and executes requests for operations under /organizations/{organizationId}/workspaces
*/
class WorkspacesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Sphericon/Generated.organizations.item.workspaces.item collection
     * @param string $workspaceId The id of the Workspace
     * @return WithWorkspaceItemRequestBuilder
    */
    public function byWorkspaceId(string $workspaceId): WithWorkspaceItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['workspaceId'] = $workspaceId;
        return new WithWorkspaceItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new WorkspacesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/organizations/{organizationId}/workspaces{?page,pageSize}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * List the Organization's Workspaces that are not yet erased, ascending by id, a page at a time
     * @param WorkspacesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<OrganizationWorkspacePage|null>
     * @throws Exception
    */
    public function get(?WorkspacesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [OrganizationWorkspacePage::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Create a Workspace in the Organization, by the rules of the console. It needs an Owner, who isan Organization Owner. It may answer with one API token of the new Workspace. A token's secret isanswered once: when the answer of a request with an `Idempotency-Key` was lost on the server, arepeat answers the Workspace that request made, with a null`apiToken`
     * @param CreateOrganizationWorkspaceInput $body A Workspace to create in the Organization
     * @param WorkspacesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CreatedOrganizationWorkspace|null>
     * @throws Exception
    */
    public function post(CreateOrganizationWorkspaceInput $body, ?WorkspacesRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CreatedOrganizationWorkspace::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * List the Organization's Workspaces that are not yet erased, ascending by id, a page at a time
     * @param WorkspacesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?WorkspacesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Create a Workspace in the Organization, by the rules of the console. It needs an Owner, who isan Organization Owner. It may answer with one API token of the new Workspace. A token's secret isanswered once: when the answer of a request with an `Idempotency-Key` was lost on the server, arepeat answers the Workspace that request made, with a null`apiToken`
     * @param CreateOrganizationWorkspaceInput $body A Workspace to create in the Organization
     * @param WorkspacesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CreateOrganizationWorkspaceInput $body, ?WorkspacesRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return WorkspacesRequestBuilder
    */
    public function withUrl(string $rawUrl): WorkspacesRequestBuilder {
        return new WorkspacesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
