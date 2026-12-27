<?php

namespace Sphericon\Generated\Messages;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;
use Sphericon\Generated\Models\MessageDeliveryState;
use Sphericon\Generated\Models\MessageKind;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MessagesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MessagesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MessagesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MessagesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MessagesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MessagesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MessagesRequestBuilderGetQueryParameters.
     * @param string|null $automationId Only the messages of this Automation
     * @param string|null $broadcastId Only the messages of this Broadcast
     * @param DateTime|null $createdAfter Only the messages whose send was decided at or after this time (`createdAt`)
     * @param DateTime|null $createdBefore Only the messages whose send was decided strictly before this time (`createdAt`)
     * @param MessageDeliveryState|null $deliveryState Only the messages in this delivery state now
     * @param MessageKind|null $kind Only the messages this asked for
     * @param int|null $page The number of the page, from 1: 1 when absent. A page past the last one is empty
     * @param int|null $pageSize Most items on the page: 25 when absent, at most 100; a larger size is refused
     * @return MessagesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $automationId = null, ?string $broadcastId = null, ?DateTime $createdAfter = null, ?DateTime $createdBefore = null, ?MessageDeliveryState $deliveryState = null, ?MessageKind $kind = null, ?int $page = null, ?int $pageSize = null): MessagesRequestBuilderGetQueryParameters {
        return new MessagesRequestBuilderGetQueryParameters($automationId, $broadcastId, $createdAfter, $createdBefore, $deliveryState, $kind, $page, $pageSize);
    }

}
