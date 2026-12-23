<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ChannelReference;
use \TypedArray\TypedCollection;

final class StoreDistributionChannelsChangedMessageRemovedDistributionChannels extends TypedCollection
{
    protected ChannelReference $type;
}
