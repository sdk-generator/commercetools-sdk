<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum TransactionDraftState: string
{
    case Failure = 'Failure';
    case Initial = 'Initial';
    case Pending = 'Pending';
    case Success = 'Success';
}
