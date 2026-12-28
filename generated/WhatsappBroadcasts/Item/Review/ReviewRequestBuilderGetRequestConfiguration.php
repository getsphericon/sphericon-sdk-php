<?php

namespace Sphericon\Generated\WhatsappBroadcasts\Item\Review;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ReviewRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ReviewRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ReviewRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ReviewRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ReviewRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ReviewRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ReviewRequestBuilderGetQueryParameters.
     * @param DateTime|null $at The instant the broadcast is planned to start at: the Send cap and the Provider limit are judged at it, and the scheduled broadcasts that start earlier count. Absent judges a draft now and a scheduled broadcast at its own time; a time in the past counts as now. A local-time schedule starts when its date and time come at the offset +14:00
     * @return ReviewRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?DateTime $at = null): ReviewRequestBuilderGetQueryParameters {
        return new ReviewRequestBuilderGetQueryParameters($at);
    }

}
