<?php

namespace Sphericon\Generated\Webhooks\Item\Attempts;

use Sphericon\Generated\Models\WebhookAttemptOutcome;

/**
 * List a Webhook endpoint's attempts, newest first, a page at a time, with the exact totals.
*/
class AttemptsRequestBuilderGetQueryParameters 
{
    /**
     * @var WebhookAttemptOutcome|null $outcome Only the attempts with this outcome
    */
    public ?WebhookAttemptOutcome $outcome = null;
    
    /**
     * @var int|null $page From 1; a page past the last one is empty
    */
    public ?int $page = null;
    
    /**
     * @var int|null $pageSize Most items on the page
    */
    public ?int $pageSize = null;
    
    /**
     * Instantiates a new AttemptsRequestBuilderGetQueryParameters and sets the default values.
     * @param WebhookAttemptOutcome|null $outcome Only the attempts with this outcome
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
    */
    public function __construct(?WebhookAttemptOutcome $outcome = null, ?int $page = null, ?int $pageSize = null) {
        $this->outcome = $outcome;
        $this->page = $page;
        $this->pageSize = $pageSize;
    }

}
