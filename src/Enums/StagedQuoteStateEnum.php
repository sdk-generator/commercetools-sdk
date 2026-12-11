<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Predefined states tracking the status of the Staged Quote.
 *
 * Used by:
 * - StagedQuoteState
 */
enum StagedQuoteStateEnum: string
{
    case Closed = 'Closed';
    case InProgress = 'InProgress';
    case Sent = 'Sent';
}
