<?php

namespace Sphericon\Generated\Messages;

use DateTime;
use Sphericon\Generated\Models\MessageDeliveryState;
use Sphericon\Generated\Models\MessageKind;

/**
 * List the Workspace's messages of every kind and Channel, newest first: what was sent, and what wasskipped or failed and why. No filter takes an address: find the Contact with`POST /contacts/lookups`, then list its messages.
*/
class MessagesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $automationId Only the messages of this Automation
    */
    public ?string $automationId = null;
    
    /**
     * @var string|null $broadcastId Only the messages of this Broadcast
    */
    public ?string $broadcastId = null;
    
    /**
     * @var DateTime|null $createdAfter Only the messages whose send was decided at or after this time (`createdAt`)
    */
    public ?DateTime $createdAfter = null;
    
    /**
     * @var DateTime|null $createdBefore Only the messages whose send was decided strictly before this time (`createdAt`)
    */
    public ?DateTime $createdBefore = null;
    
    /**
     * @var MessageDeliveryState|null $deliveryState Only the messages in this delivery state now
    */
    public ?MessageDeliveryState $deliveryState = null;
    
    /**
     * @var MessageKind|null $kind Only the messages this asked for
    */
    public ?MessageKind $kind = null;
    
    /**
     * @var int|null $page The number of the page, from 1: 1 when absent. A page past the last one is empty
    */
    public ?int $page = null;
    
    /**
     * @var int|null $pageSize Most items on the page: 25 when absent, at most 100; a larger size is refused
    */
    public ?int $pageSize = null;
    
    /**
     * Instantiates a new MessagesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $automationId Only the messages of this Automation
     * @param string|null $broadcastId Only the messages of this Broadcast
     * @param DateTime|null $createdAfter Only the messages whose send was decided at or after this time (`createdAt`)
     * @param DateTime|null $createdBefore Only the messages whose send was decided strictly before this time (`createdAt`)
     * @param MessageDeliveryState|null $deliveryState Only the messages in this delivery state now
     * @param MessageKind|null $kind Only the messages this asked for
     * @param int|null $page The number of the page, from 1: 1 when absent. A page past the last one is empty
     * @param int|null $pageSize Most items on the page: 25 when absent, at most 100; a larger size is refused
    */
    public function __construct(?string $automationId = null, ?string $broadcastId = null, ?DateTime $createdAfter = null, ?DateTime $createdBefore = null, ?MessageDeliveryState $deliveryState = null, ?MessageKind $kind = null, ?int $page = null, ?int $pageSize = null) {
        $this->automationId = $automationId;
        $this->broadcastId = $broadcastId;
        $this->createdAfter = $createdAfter;
        $this->createdBefore = $createdBefore;
        $this->deliveryState = $deliveryState;
        $this->kind = $kind;
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
