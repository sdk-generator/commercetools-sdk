<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * An Extension gets called during any of the following requests of an API call, but before the result is persisted.
 *
 * Used by:
 * - ExtensionAction
 */
enum ActionEnum: string
{
    case Create = 'Create';
    case Update = 'Update';
}
