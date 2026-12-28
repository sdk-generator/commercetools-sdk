<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\MyQuoteUpdate;

use \CommercetoolsSDK\DTOs\MyQuoteChangeMyQuoteStateAction;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['changeMyQuoteState' => MyQuoteChangeMyQuoteStateAction::class])]
    protected MyQuoteChangeMyQuoteStateAction $type;
}
