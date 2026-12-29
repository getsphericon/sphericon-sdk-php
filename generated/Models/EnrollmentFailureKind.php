<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class EnrollmentFailureKind extends Enum {
    public const TIMEOUT = "timeout";
    public const BLOCKED_ADDRESS = "blocked_address";
    public const HTTP_STATUS = "http_status";
    public const DNS = "dns";
    public const CONNECTION_REFUSED = "connection_refused";
    public const CONNECTION_RESET = "connection_reset";
    public const TLS = "tls";
    public const PROTOCOL = "protocol";
    public const NETWORK = "network";
    public const EXECUTION = "execution";
    public const INVALID_BODY = "invalid_body";
}
