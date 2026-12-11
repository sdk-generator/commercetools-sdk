<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\State;

/**
 * Transactions can be in one of the following States:
 *
 * Used by:
 * - TransactionDraft.State
 * - TransactionState
 */
enum TransactionEnum: string
{
    case Failure = 'Failure';
    case Initial = 'Initial';
    case Pending = 'Pending';
    case Success = 'Success';
}
