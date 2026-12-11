<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Roles defining how an [Associate](ctp:api:type:Associate) can interact with a Business Unit.
 *
 * Used by:
 * - AssociateRoleDeprecated
 */
enum DeprecatedEnum: string
{
    case Admin = 'Admin';
    case Buyer = 'Buyer';
}
