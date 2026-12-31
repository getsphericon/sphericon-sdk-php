<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConnectionStatus extends Enum {
    public const PAUSED = "paused";
    public const SETTINGS_UNUSABLE = "settings_unusable";
    public const PROVIDER_STOPPED = "provider_stopped";
    public const PROVIDER_REFUSED = "provider_refused";
    public const NEEDS_ATTENTION = "needs_attention";
    public const NEEDS_SETUP = "needs_setup";
    public const WORKING = "working";
}
