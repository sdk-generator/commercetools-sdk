<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\MyQuoteChangeMyQuoteStateAction;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class MyQuoteUpdateActions extends TypedCollection
{
    #[Discriminator('action', ['changeMyQuoteState' => MyQuoteChangeMyQuoteStateAction::class])]
    protected MyQuoteChangeMyQuoteStateAction $type;
}
