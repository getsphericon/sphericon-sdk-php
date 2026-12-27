<?php

namespace Sphericon\Generated\Templates;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;
use Sphericon\Generated\Models\TemplatePurpose;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TemplatesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TemplatesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TemplatesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TemplatesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TemplatesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TemplatesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TemplatesRequestBuilderGetQueryParameters.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
     * @param array<TemplatePurpose>|null $purpose Keeps the templates made for any of these purposes; every purpose when absent
     * @return TemplatesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?int $page = null, ?int $pageSize = null, ?array $purpose = null): TemplatesRequestBuilderGetQueryParameters {
        return new TemplatesRequestBuilderGetQueryParameters($page, $pageSize, $purpose);
    }

}
