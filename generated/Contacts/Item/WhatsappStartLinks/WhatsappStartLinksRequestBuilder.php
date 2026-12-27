<?php

namespace Sphericon\Generated\Contacts\Item\WhatsappStartLinks;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\IssueWhatsAppStartLinkInput;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Models\WhatsAppStartLinkResource;

/**
 * Builds and executes requests for operations under /contacts/{contactId}/whatsapp-start-links
*/
class WhatsappStartLinksRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new WhatsappStartLinksRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/contacts/{contactId}/whatsapp-start-links');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Issue a `wa.me` link for a contact. The number that sends its prefilled START is confirmed and, when free, given to the contact.
     * @param IssueWhatsAppStartLinkInput $body Request body for issuing a WhatsApp start link
     * @param WhatsappStartLinksRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WhatsAppStartLinkResource|null>
     * @throws Exception
    */
    public function post(IssueWhatsAppStartLinkInput $body, ?WhatsappStartLinksRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [WhatsAppStartLinkResource::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Issue a `wa.me` link for a contact. The number that sends its prefilled START is confirmed and, when free, given to the contact.
     * @param IssueWhatsAppStartLinkInput $body Request body for issuing a WhatsApp start link
     * @param WhatsappStartLinksRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(IssueWhatsAppStartLinkInput $body, ?WhatsappStartLinksRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return WhatsappStartLinksRequestBuilder
    */
    public function withUrl(string $rawUrl): WhatsappStartLinksRequestBuilder {
        return new WhatsappStartLinksRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
