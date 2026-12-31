<?php

namespace Sphericon\Generated\WhatsappBroadcasts\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Sphericon\Generated\Models\ProblemDetails;
use Sphericon\Generated\Models\UpdateWhatsAppBroadcastInput;
use Sphericon\Generated\Models\WhatsAppBroadcastResource;
use Sphericon\Generated\WhatsappBroadcasts\Item\Archive\ArchiveRequestBuilder;
use Sphericon\Generated\WhatsappBroadcasts\Item\Cancel\CancelRequestBuilder;
use Sphericon\Generated\WhatsappBroadcasts\Item\PickWinner\PickWinnerRequestBuilder;
use Sphericon\Generated\WhatsappBroadcasts\Item\Report\ReportRequestBuilder;
use Sphericon\Generated\WhatsappBroadcasts\Item\Review\ReviewRequestBuilder;
use Sphericon\Generated\WhatsappBroadcasts\Item\Schedule\ScheduleRequestBuilder;
use Sphericon\Generated\WhatsappBroadcasts\Item\Segment\SegmentRequestBuilder;
use Sphericon\Generated\WhatsappBroadcasts\Item\Unarchive\UnarchiveRequestBuilder;
use Sphericon\Generated\WhatsappBroadcasts\Item\Unschedule\UnscheduleRequestBuilder;

/**
 * Builds and executes requests for operations under /whatsapp-broadcasts/{broadcastId}
*/
class WithBroadcastItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The archive property
    */
    public function archive(): ArchiveRequestBuilder {
        return new ArchiveRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The cancel property
    */
    public function cancel(): CancelRequestBuilder {
        return new CancelRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pickWinner property
    */
    public function pickWinner(): PickWinnerRequestBuilder {
        return new PickWinnerRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The report property
    */
    public function report(): ReportRequestBuilder {
        return new ReportRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The review property
    */
    public function review(): ReviewRequestBuilder {
        return new ReviewRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The schedule property
    */
    public function schedule(): ScheduleRequestBuilder {
        return new ScheduleRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The segment property
    */
    public function segment(): SegmentRequestBuilder {
        return new SegmentRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unarchive property
    */
    public function unarchive(): UnarchiveRequestBuilder {
        return new UnarchiveRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unschedule property
    */
    public function unschedule(): UnscheduleRequestBuilder {
        return new UnscheduleRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithBroadcastItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/whatsapp-broadcasts/{broadcastId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Read a WhatsApp broadcast with its content. The answer's `ETag` is its Revision
     * @param WithBroadcastItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WhatsAppBroadcastResource|null>
     * @throws Exception
    */
    public function get(?WithBroadcastItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [WhatsAppBroadcastResource::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Update a draft WhatsApp broadcast by JSON Merge Patch (RFC 7396): a field the body leaves out keeps its value and `null` clears it. Requires `If-Match`. An archived broadcast is a 409, and so is one past draft. The answer's `ETag` is the new Revision
     * @param UpdateWhatsAppBroadcastInput $body Request body for updating a draft WhatsApp broadcast
     * @param WithBroadcastItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WhatsAppBroadcastResource|null>
     * @throws Exception
    */
    public function patch(UpdateWhatsAppBroadcastInput $body, ?WithBroadcastItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '412' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '428' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [WhatsAppBroadcastResource::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Read a WhatsApp broadcast with its content. The answer's `ETag` is its Revision
     * @param WithBroadcastItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?WithBroadcastItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Update a draft WhatsApp broadcast by JSON Merge Patch (RFC 7396): a field the body leaves out keeps its value and `null` clears it. Requires `If-Match`. An archived broadcast is a 409, and so is one past draft. The answer's `ETag` is the new Revision
     * @param UpdateWhatsAppBroadcastInput $body Request body for updating a draft WhatsApp broadcast
     * @param WithBroadcastItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(UpdateWhatsAppBroadcastInput $body, ?WithBroadcastItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return WithBroadcastItemRequestBuilder
    */
    public function withUrl(string $rawUrl): WithBroadcastItemRequestBuilder {
        return new WithBroadcastItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
