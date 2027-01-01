<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class WarehouseFeedStartOverReason extends Enum {
    public const STOOD_STILL = "stood_still";
    public const DATABASE_MOVED = "database_moved";
    public const TABLE_MISSING = "table_missing";
    public const BY_HAND = "by_hand";
    public const COLUMNS_GAINED = "columns_gained";
}
