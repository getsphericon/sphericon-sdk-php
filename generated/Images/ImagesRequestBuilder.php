<?php

namespace Sphericon\Generated\Images;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Psr\Http\Message\StreamInterface;
use Sphericon\Generated\Images\Item\WithImageItemRequestBuilder;
use Sphericon\Generated\Models\ImagePage;
use Sphericon\Generated\Models\ImageResource;
use Sphericon\Generated\Models\ProblemDetails;

/**
 * Builds and executes requests for operations under /images
*/
class ImagesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Sphericon/Generated.images.item collection
     * @param string $imageId Unique identifier
     * @return WithImageItemRequestBuilder
    */
    public function byImageId(string $imageId): WithImageItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['imageId'] = $imageId;
        return new WithImageItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ImagesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/images{?page,pageSize}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * List the Workspace's Images, newest first: the pictures its Members and its API tokens uploaded
     * @param ImagesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ImagePage|null>
     * @throws Exception
    */
    public function get(?ImagesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ImagePage::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Upload a picture: the file's bytes as the body, stored as they are. Send them as`application/octet-stream`, whatever the picture's type: another content type is refused (415). Thetype is read from the bytes: a PNG, a JPEG or a GIF (an animated one included); anything else, anSVG or a WebP among them, is refused (400). A file larger than the Instance's image limit, 5 MiBunless its operator set another, is refused (413). An Instance with no storage for uploads answers409 with the code `image_storage_not_configured`. The address in the answer is public and permanent:whoever has it sees the picture.
     * @param StreamInterface $body Binary request body
     * @param ImagesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ImageResource|null>
     * @throws Exception
    */
    public function post(StreamInterface $body, ?ImagesRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                'XXX' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ImageResource::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * List the Workspace's Images, newest first: the pictures its Members and its API tokens uploaded
     * @param ImagesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ImagesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Upload a picture: the file's bytes as the body, stored as they are. Send them as`application/octet-stream`, whatever the picture's type: another content type is refused (415). Thetype is read from the bytes: a PNG, a JPEG or a GIF (an animated one included); anything else, anSVG or a WebP among them, is refused (400). A file larger than the Instance's image limit, 5 MiBunless its operator set another, is refused (413). An Instance with no storage for uploads answers409 with the code `image_storage_not_configured`. The address in the answer is public and permanent:whoever has it sees the picture.
     * @param StreamInterface $body Binary request body
     * @param ImagesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(StreamInterface $body, ?ImagesRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setStreamContent($body, "application/octet-stream");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return ImagesRequestBuilder
    */
    public function withUrl(string $rawUrl): ImagesRequestBuilder {
        return new ImagesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
