<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - AttributeDefinition.Level
 * - AttributeDefinitionDraft.Level
 * - AttributeLevelEnum
 */
enum LevelEnum: string
{
    case Product = 'Product';
    case Variant = 'Variant';
}
