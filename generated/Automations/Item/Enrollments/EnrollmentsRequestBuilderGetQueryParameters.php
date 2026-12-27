<?php

namespace Sphericon\Generated\Automations\Item\Enrollments;

use Sphericon\Generated\Models\EnrollmentProgressState;

/**
 * List an Automation's Enrollments, newest first. Needs the enrollments:read and contacts:read scopes.
*/
class EnrollmentsRequestBuilderGetQueryParameters 
{
    /**
     * @var int|null $page From 1; a page past the last one is empty
    */
    public ?int $page = null;
    
    /**
     * @var int|null $pageSize Most items on the page
    */
    public ?int $pageSize = null;
    
    /**
     * @var EnrollmentProgressState|null $progressState Only Enrollments in this progress state
    */
    public ?EnrollmentProgressState $progressState = null;
    
    /**
     * Instantiates a new EnrollmentsRequestBuilderGetQueryParameters and sets the default values.
     * @param int|null $page From 1; a page past the last one is empty
     * @param int|null $pageSize Most items on the page
     * @param EnrollmentProgressState|null $progressState Only Enrollments in this progress state
    */
    public function __construct(?int $page = null, ?int $pageSize = null, ?EnrollmentProgressState $progressState = null) {
        $this->page = $page;
        $this->pageSize = $pageSize;
        $this->progressState = $progressState;
    }

}
