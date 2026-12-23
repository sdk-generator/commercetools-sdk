<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StagedOrderSetParcelItemsActionItems;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetParcelItemsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public StagedOrderSetParcelItemsActionItems $items;

    public string $parcelId;

    public string $parcelKey;
}
