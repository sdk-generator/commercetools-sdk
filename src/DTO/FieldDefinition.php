<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\TextInputHint;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class FieldDefinition extends DTO
{
    public TextInputHint $inputHint;

    #[Required]
    public LocalizedString $label;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 36)]
    public string $name;

    #[Required]
    public bool $required;

    #[Discriminator('name', ['Boolean' => CustomFieldBooleanType::class, 'Date' => CustomFieldDateType::class, 'DateTime' => CustomFieldDateTimeType::class, 'Enum' => CustomFieldEnumType::class, 'LocalizedEnum' => CustomFieldLocalizedEnumType::class, 'LocalizedString' => CustomFieldLocalizedStringType::class, 'Money' => CustomFieldMoneyType::class, 'Number' => CustomFieldNumberType::class, 'Reference' => CustomFieldReferenceType::class, 'Set' => CustomFieldSetType::class, 'String' => CustomFieldStringType::class, 'Time' => CustomFieldTimeType::class]), Required]
    public CustomFieldEnumType|CustomFieldLocalizedEnumType|CustomFieldReferenceType|CustomFieldSetType|CustomFieldBooleanType|CustomFieldDateType|CustomFieldDateTimeType|CustomFieldLocalizedStringType|CustomFieldMoneyType|CustomFieldNumberType|CustomFieldStringType|CustomFieldTimeType $type;
}
