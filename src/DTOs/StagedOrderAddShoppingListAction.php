<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderAddShoppingListAction extends DTO
{
    #[Required]
    public string $action;

    public ChannelResourceIdentifier $distributionChannel;

    #[Required]
    public ShoppingListResourceIdentifier $shoppingList;

    public ChannelResourceIdentifier $supplyChannel;
}
