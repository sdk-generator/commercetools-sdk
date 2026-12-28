<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ChannelUpdate;

use \CommercetoolsSDK\DTOs\{
    ChannelAddRolesAction, ChannelChangeDescriptionAction, ChannelChangeKeyAction, ChannelChangeNameAction,
    ChannelRemoveRolesAction, ChannelSetAddressAction, ChannelSetAddressCustomFieldAction,
    ChannelSetAddressCustomTypeAction, ChannelSetCustomFieldAction, ChannelSetCustomTypeAction,
    ChannelSetGeoLocationAction, ChannelSetRolesAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addRoles' => ChannelAddRolesAction::class, 'changeDescription' => ChannelChangeDescriptionAction::class, 'changeKey' => ChannelChangeKeyAction::class, 'changeName' => ChannelChangeNameAction::class, 'removeRoles' => ChannelRemoveRolesAction::class, 'setAddress' => ChannelSetAddressAction::class, 'setAddressCustomField' => ChannelSetAddressCustomFieldAction::class, 'setAddressCustomType' => ChannelSetAddressCustomTypeAction::class, 'setCustomField' => ChannelSetCustomFieldAction::class, 'setCustomType' => ChannelSetCustomTypeAction::class, 'setGeoLocation' => ChannelSetGeoLocationAction::class, 'setRoles' => ChannelSetRolesAction::class])]
    protected ChannelAddRolesAction|ChannelChangeDescriptionAction|ChannelChangeKeyAction|ChannelChangeNameAction|ChannelRemoveRolesAction|ChannelSetAddressAction|ChannelSetAddressCustomFieldAction|ChannelSetAddressCustomTypeAction|ChannelSetCustomFieldAction|ChannelSetCustomTypeAction|ChannelSetGeoLocationAction|ChannelSetRolesAction $type;
}
