<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Role;

/**
 * For some resource types, a State can fulfill the following predefined roles:
 *
 * Used by:
 * - StateRoleEnum
 */
enum StateEnum: string
{
    case Return_ = 'Return';
    case ReviewIncludedInStatistics = 'ReviewIncludedInStatistics';
}
