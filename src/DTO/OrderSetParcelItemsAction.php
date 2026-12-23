<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\OrderSetParcelItemsActionItems;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSetParcelItemsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public OrderSetParcelItemsActionItems $items;

    public string $parcelId;

    public string $parcelKey;
}
