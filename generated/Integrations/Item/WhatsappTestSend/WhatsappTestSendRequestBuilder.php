<?php

namespace Sphericon\Generated\Integrations\Item\WhatsappTestSend;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Models\TestSendWhatsAppInput;

/**
 * Builds and executes requests for operations under /integrations/{integrationId}/whatsapp-test-send
*/
class WhatsappTestSendRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new WhatsappTestSendRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/integrations/{integrationId}/whatsapp-test-send');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Send a WhatsApp template message to the phone number given through this Integration, with sample merge data. It skips Send-eligibility and leaves no message and no figure. Answers 204. Through an Agent connection without mcp:send, any phone number is refused with 400 (ADR 0132).
     * @param TestSendWhatsAppInput $body Request body for the Test send of a WhatsApp message
     * @param WhatsappTestSendRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<void|null>
     * @throws Exception
    */
    public function post(TestSendWhatsAppInput $body, ?WhatsappTestSendRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendNoContentAsync($requestInfo, $errorMappings);
    }

    /**
     * Send a WhatsApp template message to the phone number given through this Integration, with sample merge data. It skips Send-eligibility and leaves no message and no figure. Answers 204. Through an Agent connection without mcp:send, any phone number is refused with 400 (ADR 0132).
     * @param TestSendWhatsAppInput $body Request body for the Test send of a WhatsApp message
     * @param WhatsappTestSendRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(TestSendWhatsAppInput $body, ?WhatsappTestSendRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/problem+json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return WhatsappTestSendRequestBuilder
    */
    public function withUrl(string $rawUrl): WhatsappTestSendRequestBuilder {
        return new WhatsappTestSendRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
