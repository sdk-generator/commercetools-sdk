<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Defines whether the Stores of the Business Unit are set directly on the Business Unit or are inherited from its parent unit.
 *
 * Used by:
 * - BusinessUnitStoreMode
 * - Division.StoreMode
 * - DivisionDraft.StoreMode
 */
enum StoreModeEnum: string
{
    case Explicit = 'Explicit';
    case FromParent = 'FromParent';
}
