<?php

namespace Sphericon\Generated\Webhooks\Item\Attempts;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;
use Sphericon\Generated\Models\WebhookAttemptOutcome;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AttemptsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AttemptsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AttemptsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AttemptsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AttemptsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AttemptsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AttemptsRequestBuilderGetQueryParameters.
     * @param WebhookAttemptOutcome|null $outcome Only the attempts with this outcome
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
     * @return AttemptsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?WebhookAttemptOutcome $outcome = null, ?int $page = null, ?int $pageSize = null): AttemptsRequestBuilderGetQueryParameters {
        return new AttemptsRequestBuilderGetQueryParameters($outcome, $page, $pageSize);
    }

}
