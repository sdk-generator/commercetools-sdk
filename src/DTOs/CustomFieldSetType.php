<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\DTOs\FieldType\{Option10, Option11, Option12, Option5, Option6, Option7, Option8, Option9};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CustomFieldSetType extends DTO
{
    #[Required]
    public string $name;

    #[Discriminator('name', ['Boolean' => Option5::class, 'Date' => Option6::class, 'DateTime' => Option7::class, 'Enum' => CustomFieldEnumType::class, 'LocalizedEnum' => CustomFieldLocalizedEnumType::class, 'LocalizedString' => Option8::class, 'Money' => Option9::class, 'Number' => Option10::class, 'Reference' => CustomFieldReferenceType::class, 'Set' => CustomFieldSetType::class, 'String' => Option11::class, 'Time' => Option12::class]), Required]
    public CustomFieldEnumType|CustomFieldLocalizedEnumType|CustomFieldReferenceType|CustomFieldSetType|Option5|Option6|Option7|Option8|Option9|Option10|Option11|Option12 $elementType;
}
