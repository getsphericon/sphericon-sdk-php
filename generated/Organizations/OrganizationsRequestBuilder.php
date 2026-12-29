<?php

namespace Sphericon\Generated\Organizations;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Sphericon\Generated\Organizations\Item\WithOrganizationItemRequestBuilder;

/**
 * Builds and executes requests for operations under /organizations
*/
class OrganizationsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Sphericon/Generated.organizations.item collection
     * @param string $organizationId The id of the Organization the token belongs to
     * @return WithOrganizationItemRequestBuilder
    */
    public function byOrganizationId(string $organizationId): WithOrganizationItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['organizationId'] = $organizationId;
        return new WithOrganizationItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new OrganizationsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/organizations');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
