<?php

namespace Sphericon\Generated\Organizations\Item\Workspaces\Item\Memberships;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Sphericon\Generated\Organizations\Item\Workspaces\Item\Memberships\Item\WithMembershipItemRequestBuilder;

/**
 * Builds and executes requests for operations under /organizations/{organizationId}/workspaces/{workspaceId}/memberships
*/
class MembershipsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Sphericon/Generated.organizations.item.workspaces.item.memberships.item collection
     * @param string $membershipId The id of the Membership
     * @return WithMembershipItemRequestBuilder
    */
    public function byMembershipId(string $membershipId): WithMembershipItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['membershipId'] = $membershipId;
        return new WithMembershipItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new MembershipsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/organizations/{organizationId}/workspaces/{workspaceId}/memberships');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
