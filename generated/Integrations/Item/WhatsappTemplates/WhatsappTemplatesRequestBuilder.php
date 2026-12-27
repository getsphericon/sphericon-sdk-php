<?php

namespace Sphericon\Generated\Integrations\Item\WhatsappTemplates;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Models\WhatsAppTemplateList;

/**
 * Builds and executes requests for operations under /integrations/{integrationId}/whatsapp-templates
*/
class WhatsappTemplatesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new WhatsappTemplatesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/integrations/{integrationId}/whatsapp-templates');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * The approved marketing templates of a WhatsApp Integration's Messaging account, read from Meta now: sphericon keeps no copy. An Integration of another Channel is a 404, and Meta's refusal a 400.
     * @param WhatsappTemplatesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WhatsAppTemplateList|null>
     * @throws Exception
    */
    public function get(?WhatsappTemplatesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [WhatsAppTemplateList::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * The approved marketing templates of a WhatsApp Integration's Messaging account, read from Meta now: sphericon keeps no copy. An Integration of another Channel is a 404, and Meta's refusal a 400.
     * @param WhatsappTemplatesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?WhatsappTemplatesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return WhatsappTemplatesRequestBuilder
    */
    public function withUrl(string $rawUrl): WhatsappTemplatesRequestBuilder {
        return new WhatsappTemplatesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
