<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class AttributeSetType extends DTO
{
    #[Required]
    public string $name;

    #[Discriminator('name', ['boolean' => AttributeBooleanType::class, 'date' => AttributeDateType::class, 'datetime' => AttributeDateTimeType::class, 'enum' => AttributeEnumType::class, 'lenum' => AttributeLocalizedEnumType::class, 'ltext' => AttributeLocalizableTextType::class, 'money' => AttributeMoneyType::class, 'nested' => AttributeNestedType::class, 'number' => AttributeNumberType::class, 'reference' => AttributeReferenceType::class, 'set' => AttributeSetType::class, 'text' => AttributeTextType::class, 'time' => AttributeTimeType::class]), Required]
    public AttributeEnumType|AttributeLocalizedEnumType|AttributeNestedType|AttributeReferenceType|AttributeSetType|AttributeBooleanType|AttributeDateType|AttributeDateTimeType|AttributeLocalizableTextType|AttributeMoneyType|AttributeNumberType|AttributeTextType|AttributeTimeType $elementType;
}
