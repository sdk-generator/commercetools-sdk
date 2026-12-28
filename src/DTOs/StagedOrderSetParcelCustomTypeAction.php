<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\FieldContainer;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetParcelCustomTypeAction extends DTO
{
    #[Required]
    public string $action;

    public FieldContainer $fields;

    public string $parcelId;

    public string $parcelKey;

    public TypeResourceIdentifier $type;
}
