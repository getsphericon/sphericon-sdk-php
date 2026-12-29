<?php

namespace Sphericon\Generated\Organizations\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Sphericon\Generated\Organizations\Item\Invitations\InvitationsRequestBuilder;
use Sphericon\Generated\Organizations\Item\People\PeopleRequestBuilder;
use Sphericon\Generated\Organizations\Item\Workspaces\WorkspacesRequestBuilder;

/**
 * Builds and executes requests for operations under /organizations/{organizationId}
*/
class WithOrganizationItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The invitations property
    */
    public function invitations(): InvitationsRequestBuilder {
        return new InvitationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The people property
    */
    public function people(): PeopleRequestBuilder {
        return new PeopleRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The workspaces property
    */
    public function workspaces(): WorkspacesRequestBuilder {
        return new WorkspacesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithOrganizationItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/organizations/{organizationId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
