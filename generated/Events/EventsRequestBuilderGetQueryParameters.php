<?php

namespace Sphericon\Generated\Events;

use DateTime;

/**
 * List the Workspace's Events, the last recorded first: a customer's own and the System events,such as a message opened or a Contact created. A row says what happened, to which Contact andwhen; read the Event for its properties.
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
     * @var DateTime|null $createdAfter Only the Events recorded at or after this time (`createdAt`, not when they happened)
    */
    public ?DateTime $createdAfter = null;
    
    /**
     * @var DateTime|null $createdBefore Only the Events recorded strictly before this time (`createdAt`, not when they happened)
    */
    public ?DateTime $createdBefore = null;
    
    /**
     * @var bool|null $includeMachine true lists the opens and clicks made by software too; the default leaves them out
    */
    public ?bool $includeMachine = null;
    
    /**
     * @var int|null $page The number of the page, from 1: 1 when absent. A page past the last one is empty
    */
    public ?int $page = null;
    
    /**
     * @var int|null $pageSize Most items on the page: 25 when absent, at most 100; a larger size is refused
    */
    public ?int $pageSize = null;
    
    /**
     * Instantiates a new EventsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $action Only the Events of this action
     * @param string|null $automationId Only the Events about this Automation: its Enrollments and its messages
     * @param string|null $broadcastId Only the Events about a message of this Broadcast
     * @param string|null $contactId Only the Events linked to this Contact
     * @param DateTime|null $createdAfter Only the Events recorded at or after this time (`createdAt`, not when they happened)
     * @param DateTime|null $createdBefore Only the Events recorded strictly before this time (`createdAt`, not when they happened)
     * @param bool|null $includeMachine true lists the opens and clicks made by software too; the default leaves them out
     * @param int|null $page The number of the page, from 1: 1 when absent. A page past the last one is empty
     * @param int|null $pageSize Most items on the page: 25 when absent, at most 100; a larger size is refused
    */
    public function __construct(?string $action = null, ?string $automationId = null, ?string $broadcastId = null, ?string $contactId = null, ?DateTime $createdAfter = null, ?DateTime $createdBefore = null, ?bool $includeMachine = null, ?int $page = null, ?int $pageSize = null) {
        $this->action = $action;
        $this->automationId = $automationId;
        $this->broadcastId = $broadcastId;
        $this->contactId = $contactId;
        $this->createdAfter = $createdAfter;
        $this->createdBefore = $createdBefore;
        $this->includeMachine = $includeMachine;
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
