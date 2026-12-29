<?php

namespace Sphericon\Generated\Organizations\Item\Workspaces\Item\Memberships\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\OrganizationMembershipResource;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Models\UpdateOrganizationMembershipInput;

/**
 * Builds and executes requests for operations under /organizations/{organizationId}/workspaces/{workspaceId}/memberships/{membershipId}
*/
class WithMembershipItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new WithMembershipItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/organizations/{organizationId}/workspaces/{workspaceId}/memberships/{membershipId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Change a person's Role in one Workspace between `member` and `admin`. An Owner's Role is notchanged here (409), nor a Deactivated member's. Recorded in the Workspace's Audit log
     * @param UpdateOrganizationMembershipInput $body The body of a Role change
     * @param WithMembershipItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<OrganizationMembershipResource|null>
     * @throws Exception
    */
    public function patch(UpdateOrganizationMembershipInput $body, ?WithMembershipItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [OrganizationMembershipResource::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Change a person's Role in one Workspace between `member` and `admin`. An Owner's Role is notchanged here (409), nor a Deactivated member's. Recorded in the Workspace's Audit log
     * @param UpdateOrganizationMembershipInput $body The body of a Role change
     * @param WithMembershipItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(UpdateOrganizationMembershipInput $body, ?WithMembershipItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return WithMembershipItemRequestBuilder
    */
    public function withUrl(string $rawUrl): WithMembershipItemRequestBuilder {
        return new WithMembershipItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
