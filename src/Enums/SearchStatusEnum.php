<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Specifies the status of the [Business Unit Search](/api/projects/business-unit-search) index.
 * You can change the status using the [Change Business Unit Search Status](ctp:api:type:ProjectChangeBusinessUnitSearchStatusAction) update action.
 *
 * Used by:
 * - BusinessUnitSearchStatus
 * - CustomerSearchStatus
 * - OrderSearchStatus
 */
enum SearchStatusEnum: string
{
    case Activated = 'Activated';
    case Deactivated = 'Deactivated';
}
