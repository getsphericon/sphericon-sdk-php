<?php

namespace Sphericon\Generated\Events;

use DateTime;

/**
 * List the Workspace's Events, the newest first by `occurredAt` (and by id among those of one moment): a customer's own and the System events,such as a message opened or a Contact created. A row says what happened, to which Contact andwhen; read the Event for its properties.
*/
class EventsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $action Only the Events of this action
    */
    public ?string $action = null;
    
    /**
     * @var string|null $automationId Only the Events about this Automation: its Enrollments and its messages
    */
    public ?string $automationId = null;
    
    /**
     * @var string|null $broadcastId Only the Events about a message of this Broadcast
    */
    public ?string $broadcastId = null;
    
    /**
     * @var string|null $contactId Only the Events linked to this Contact
    */
    public ?string $contactId = null;
    
    /**
     * @var bool|null $includeMachine true lists the opens and clicks made by software too; the default leaves them out
    */
    public ?bool $includeMachine = null;
    
    /**
     * @var DateTime|null $occurredAfter Only the Events that happened at or after this time (`occurredAt`, not when they were recorded):an Event loaded as history is found at the time it happened. To follow new Events, use Webhookendpoints rather than this filter; history is not delivered to them.
    */
    public ?DateTime $occurredAfter = null;
    
    /**
     * @var DateTime|null $occurredBefore Only the Events that happened strictly before this time (`occurredAt`, not when they wererecorded): an Event loaded as history is found at the time it happened. To follow new Events, useWebhook endpoints rather than this filter; history is not delivered to them.
    */
    public ?DateTime $occurredBefore = null;
    
    /**
     * @var int|null $page From 1; a page past the last one is empty
    */
    public ?int $page = null;
    
    /**
     * @var int|null $pageSize Most items on the page
    */
    public ?int $pageSize = null;
    
    /**
     * Instantiates a new EventsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $action Only the Events of this action
     * @param string|null $automationId Only the Events about this Automation: its Enrollments and its messages
     * @param string|null $broadcastId Only the Events about a message of this Broadcast
     * @param string|null $contactId Only the Events linked to this Contact
     * @param bool|null $includeMachine true lists the opens and clicks made by software too; the default leaves them out
     * @param DateTime|null $occurredAfter Only the Events that happened at or after this time (`occurredAt`, not when they were recorded):an Event loaded as history is found at the time it happened. To follow new Events, use Webhookendpoints rather than this filter; history is not delivered to them.
     * @param DateTime|null $occurredBefore Only the Events that happened strictly before this time (`occurredAt`, not when they wererecorded): an Event loaded as history is found at the time it happened. To follow new Events, useWebhook endpoints rather than this filter; history is not delivered to them.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
    */
    public function __construct(?string $action = null, ?string $automationId = null, ?string $broadcastId = null, ?string $contactId = null, ?bool $includeMachine = null, ?DateTime $occurredAfter = null, ?DateTime $occurredBefore = null, ?int $page = null, ?int $pageSize = null) {
        $this->action = $action;
        $this->automationId = $automationId;
        $this->broadcastId = $broadcastId;
        $this->contactId = $contactId;
        $this->includeMachine = $includeMachine;
        $this->occurredAfter = $occurredAfter;
        $this->occurredBefore = $occurredBefore;
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
