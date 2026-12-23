<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ChannelResourceIdentifier;
use \TypedArray\TypedCollection;

final class StoreDraftDistributionChannels extends TypedCollection
{
    protected ChannelResourceIdentifier $type;
}
