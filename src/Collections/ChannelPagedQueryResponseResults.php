<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Channel;
use \TypedArray\TypedCollection;

final class ChannelPagedQueryResponseResults extends TypedCollection
{
    protected Channel $type;
}
