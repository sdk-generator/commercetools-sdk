<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CustomFieldSetType extends DTO
{
    #[Required]
    public string $name;

    #[Discriminator('name', ['Boolean' => CustomFieldBooleanType::class, 'Date' => CustomFieldDateType::class, 'DateTime' => CustomFieldDateTimeType::class, 'Enum' => CustomFieldEnumType::class, 'LocalizedEnum' => CustomFieldLocalizedEnumType::class, 'LocalizedString' => CustomFieldLocalizedStringType::class, 'Money' => CustomFieldMoneyType::class, 'Number' => CustomFieldNumberType::class, 'Reference' => CustomFieldReferenceType::class, 'Set' => CustomFieldSetType::class, 'String' => CustomFieldStringType::class, 'Time' => CustomFieldTimeType::class]), Required]
    public CustomFieldEnumType|CustomFieldLocalizedEnumType|CustomFieldReferenceType|CustomFieldSetType|CustomFieldBooleanType|CustomFieldDateType|CustomFieldDateTimeType|CustomFieldLocalizedStringType|CustomFieldMoneyType|CustomFieldNumberType|CustomFieldStringType|CustomFieldTimeType $elementType;
}
