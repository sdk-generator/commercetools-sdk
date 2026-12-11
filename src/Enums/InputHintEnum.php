<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * A text input hint is a string with one of the following values:
 *
 * Used by:
 * - AttributeDefinitionDraft.InputHint
 * - FieldDefinition.InputHint
 * - TextInputHint
 * - TypeTextInputHint
 */
enum InputHintEnum: string
{
    case MultiLine = 'MultiLine';
    case SingleLine = 'SingleLine';
}
