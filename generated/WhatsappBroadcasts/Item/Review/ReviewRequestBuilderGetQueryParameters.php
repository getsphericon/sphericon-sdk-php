<?php

namespace Sphericon\Generated\WhatsappBroadcasts\Item\Review;

use DateTime;

/**
 * Read what scheduling the broadcast would approve (ADR 0132, ADR 0272): every author of a change to it since it was last scheduled or sent, the revision that was read on, the `recipients` it would take now (absent while no audience is chosen) and every reason Schedule would refuse it in `refusals`, each with the code Schedule refuses with and the field at fault. A broadcast that cannot be sent is still answered with 200; only an unknown broadcast is a 404. Not send-class: over MCP no mcp:send.
*/
class ReviewRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $at The instant the broadcast is planned to start at: the Send cap and the Provider limit are judged at it, and the scheduled broadcasts that start earlier count. Absent judges a draft now and a scheduled broadcast at its own time; a time in the past counts as now. A local-time schedule starts when its date and time come at the offset +14:00
    */
    public ?DateTime $at = null;
    
    /**
     * Instantiates a new ReviewRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $at The instant the broadcast is planned to start at: the Send cap and the Provider limit are judged at it, and the scheduled broadcasts that start earlier count. Absent judges a draft now and a scheduled broadcast at its own time; a time in the past counts as now. A local-time schedule starts when its date and time come at the offset +14:00
    */
    public function __construct(?DateTime $at = null) {
        $this->at = $at;
    }

}
