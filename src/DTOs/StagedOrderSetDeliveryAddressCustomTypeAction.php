<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\FieldContainer;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetDeliveryAddressCustomTypeAction extends DTO
{
    #[Required]
    public string $action;

    public string $deliveryId;

    public string $deliveryKey;

    public FieldContainer $fields;

    public TypeResourceIdentifier $type;
}
