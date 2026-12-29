<?php

namespace Sphericon\Generated\Organizations\Item\Invitations;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\CreatedOrganizationInvitations;
use Sphericon\Generated\Models\CreateOrganizationInvitationsInput;
use Sphericon\Generated\Models\ProblemDetails;

/**
 * Builds and executes requests for operations under /organizations/{organizationId}/invitations
*/
class InvitationsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new InvitationsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/organizations/{organizationId}/invitations');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Invite addresses into several Workspaces: each gets one email and one link that admits to allof them. A Workspace the address is already a member of is skipped and named. The Invitationswork while this token does. 404 for a Workspace that is not the Organization's; 409 for one thatis suspended or deleted, and past the daily limit of invited addresses, which counts an addressonce however many Workspaces it names. When the answer of a request with an `Idempotency-Key`was lost on the server, a repeat answers what that request invited and sends no email
     * @param CreateOrganizationInvitationsInput $body Addresses to invite into several Workspaces of the Organization at once
     * @param InvitationsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CreatedOrganizationInvitations|null>
     * @throws Exception
    */
    public function post(CreateOrganizationInvitationsInput $body, ?InvitationsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CreatedOrganizationInvitations::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Invite addresses into several Workspaces: each gets one email and one link that admits to allof them. A Workspace the address is already a member of is skipped and named. The Invitationswork while this token does. 404 for a Workspace that is not the Organization's; 409 for one thatis suspended or deleted, and past the daily limit of invited addresses, which counts an addressonce however many Workspaces it names. When the answer of a request with an `Idempotency-Key`was lost on the server, a repeat answers what that request invited and sends no email
     * @param CreateOrganizationInvitationsInput $body Addresses to invite into several Workspaces of the Organization at once
     * @param InvitationsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CreateOrganizationInvitationsInput $body, ?InvitationsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return InvitationsRequestBuilder
    */
    public function withUrl(string $rawUrl): InvitationsRequestBuilder {
        return new InvitationsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
