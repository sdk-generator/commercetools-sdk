<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\DTOs\AttributeType\{Option10, Option11, Option12, Option13, Option6, Option7, Option8, Option9};
use \CommercetoolsSDK\Enums\{
    AttributeDefinitionDraftAttributeConstraint, AttributeDefinitionDraftInputHint, AttributeDefinitionDraftLevel
};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AttributeDefinitionDraft extends DTO
{
    public AttributeDefinitionDraftAttributeConstraint $attributeConstraint;

    public AttributeDefinitionDraftInputHint $inputHint;

    public LocalizedString $inputTip;

    #[Required]
    public bool $isRequired;

    public bool $isSearchable;

    #[Required]
    public LocalizedString $label;

    public AttributeDefinitionDraftLevel $level;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $name;

    public bool $savedToLineItem;

    #[Discriminator('name', ['boolean' => Option6::class, 'date' => Option7::class, 'datetime' => Option8::class, 'enum' => AttributeEnumType::class, 'lenum' => AttributeLocalizedEnumType::class, 'ltext' => Option9::class, 'money' => Option10::class, 'nested' => AttributeNestedType::class, 'number' => Option11::class, 'reference' => AttributeReferenceType::class, 'set' => AttributeSetType::class, 'text' => Option12::class, 'time' => Option13::class]), Required]
    public AttributeEnumType|AttributeLocalizedEnumType|AttributeNestedType|AttributeReferenceType|AttributeSetType|Option6|Option7|Option8|Option9|Option10|Option11|Option12|Option13 $type;
}
