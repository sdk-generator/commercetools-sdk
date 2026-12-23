<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\FieldContainer;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetReturnItemCustomTypeAction extends DTO
{
    #[Required]
    public string $action;

    public FieldContainer $fields;

    public string $returnItemId;

    public string $returnItemKey;

    public TypeResourceIdentifier $type;
}
