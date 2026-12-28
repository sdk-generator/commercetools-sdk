<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ZoneUpdate;

use \CommercetoolsSDK\DTOs\{
    ZoneAddLocationAction, ZoneChangeNameAction, ZoneRemoveLocationAction, ZoneSetDescriptionAction, ZoneSetKeyAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addLocation' => ZoneAddLocationAction::class, 'changeName' => ZoneChangeNameAction::class, 'removeLocation' => ZoneRemoveLocationAction::class, 'setDescription' => ZoneSetDescriptionAction::class, 'setKey' => ZoneSetKeyAction::class])]
    protected ZoneAddLocationAction|ZoneChangeNameAction|ZoneRemoveLocationAction|ZoneSetDescriptionAction|ZoneSetKeyAction $type;
}
