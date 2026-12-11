<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * [QuoteStates](ctp:api:type:QuoteState) that can be set using the [Change My Quote State](ctp:api:type:MyQuoteChangeMyQuoteStateAction) update action.
 *
 * Used by:
 * - MyQuoteState
 */
enum QuoteStateEnum: string
{
    case Accepted = 'Accepted';
    case Declined = 'Declined';
}
