<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\DTOs\AttributeType\{Option10, Option11, Option12, Option13, Option6, Option7, Option8, Option9};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class AttributeSetType extends DTO
{
    #[Required]
    public string $name;

    #[Discriminator('name', ['boolean' => Option6::class, 'date' => Option7::class, 'datetime' => Option8::class, 'enum' => AttributeEnumType::class, 'lenum' => AttributeLocalizedEnumType::class, 'ltext' => Option9::class, 'money' => Option10::class, 'nested' => AttributeNestedType::class, 'number' => Option11::class, 'reference' => AttributeReferenceType::class, 'set' => AttributeSetType::class, 'text' => Option12::class, 'time' => Option13::class]), Required]
    public AttributeEnumType|AttributeLocalizedEnumType|AttributeNestedType|AttributeReferenceType|AttributeSetType|Option6|Option7|Option8|Option9|Option10|Option11|Option12|Option13 $elementType;
}
