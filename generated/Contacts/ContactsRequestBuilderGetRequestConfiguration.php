<?php

namespace Sphericon\Generated\Contacts;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ContactsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ContactsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ContactsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ContactsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ContactsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ContactsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ContactsRequestBuilderGetQueryParameters.
     * @param DateTime|null $createdAfter Only the Contacts created at or after this time
     * @param int|null $page The number of the page, from 1: 1 when absent. A page past the last one is empty
     * @param int|null $pageSize Most items on the page: 25 when absent, at most 100; a larger size is refused
     * @param string|null $segmentId Only the Contacts this Segment matches now, for a token that has `segments:read` too. An unknown Segment answers 404
     * @param string|null $tag Only the Contacts that carry the Tag of this name, whatever its case
     * @param DateTime|null $updatedAfter Only the Contacts whose `updatedAt` is at or after this time
     * @return ContactsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?DateTime $createdAfter = null, ?int $page = null, ?int $pageSize = null, ?string $segmentId = null, ?string $tag = null, ?DateTime $updatedAfter = null): ContactsRequestBuilderGetQueryParameters {
        return new ContactsRequestBuilderGetQueryParameters($createdAfter, $page, $pageSize, $segmentId, $tag, $updatedAfter);
    }

}
