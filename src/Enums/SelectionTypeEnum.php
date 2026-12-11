<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * The following types of Product Selections are supported:
 *
 * Used by:
 * - ProductSelectionDraft.Type
 * - ProductSelectionTypeEnum
 */
enum SelectionTypeEnum: string
{
    case Individual = 'individual';
    case IndividualExclusion = 'individualExclusion';
}
