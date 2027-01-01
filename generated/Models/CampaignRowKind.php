<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CampaignRowKind extends Enum {
    public const CAMPAIGN = "campaign";
    public const SPEND_WITHOUT_VISITS = "spend_without_visits";
    public const VISITS_WITHOUT_CAMPAIGN = "visits_without_campaign";
    public const ORDERS_WITHOUT_SOURCE = "orders_without_source";
}
