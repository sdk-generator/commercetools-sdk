<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Predefined states tracking the status of the Quote Request in the negotiation process.
 *
 * Used by:
 * - QuoteRequestState
 */
enum RequestStateEnum: string
{
    case Accepted = 'Accepted';
    case Cancelled = 'Cancelled';
    case Closed = 'Closed';
    case Rejected = 'Rejected';
    case Submitted = 'Submitted';
}
