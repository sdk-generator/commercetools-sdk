<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\State;

/**
 * Predefined states tracking the status of the Quote.
 *
 * Used by:
 * - QuoteState
 */
enum QuoteEnum: string
{
    case Accepted = 'Accepted';
    case Declined = 'Declined';
    case DeclinedForRenegotiation = 'DeclinedForRenegotiation';
    case Pending = 'Pending';
    case RenegotiationAddressed = 'RenegotiationAddressed';
    case Withdrawn = 'Withdrawn';
}
