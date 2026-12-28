<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\FieldContainer;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyShoppingListSetTextLineItemCustomTypeAction extends DTO
{
    #[Required]
    public string $action;

    public FieldContainer $fields;

    public string $textLineItemId;

    public string $textLineItemKey;

    public TypeResourceIdentifier $type;
}
