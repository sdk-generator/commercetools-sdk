<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\{AttributeConstraintEnum, AttributeLevelEnum, TextInputHint};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AttributeDefinition extends DTO
{
    #[Required]
    public AttributeConstraintEnum $attributeConstraint;

    #[Required]
    public TextInputHint $inputHint;

    public LocalizedString $inputTip;

    #[Required]
    public bool $isRequired;

    #[Required]
    public bool $isSearchable;

    #[Required]
    public LocalizedString $label;

    #[Required]
    public AttributeLevelEnum $level;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $name;

    #[Required]
    public bool $savedToLineItem;

    #[Discriminator('name', ['boolean' => AttributeBooleanType::class, 'date' => AttributeDateType::class, 'datetime' => AttributeDateTimeType::class, 'enum' => AttributeEnumType::class, 'lenum' => AttributeLocalizedEnumType::class, 'ltext' => AttributeLocalizableTextType::class, 'money' => AttributeMoneyType::class, 'nested' => AttributeNestedType::class, 'number' => AttributeNumberType::class, 'reference' => AttributeReferenceType::class, 'set' => AttributeSetType::class, 'text' => AttributeTextType::class, 'time' => AttributeTimeType::class]), Required]
    public AttributeEnumType|AttributeLocalizedEnumType|AttributeNestedType|AttributeReferenceType|AttributeSetType|AttributeBooleanType|AttributeDateType|AttributeDateTimeType|AttributeLocalizableTextType|AttributeMoneyType|AttributeNumberType|AttributeTextType|AttributeTimeType $type;
}
