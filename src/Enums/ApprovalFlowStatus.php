<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ApprovalFlowStatus: string
{
    case Approved = 'Approved';
    case Pending = 'Pending';
    case Rejected = 'Rejected';
}
