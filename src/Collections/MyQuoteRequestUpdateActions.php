<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\MyQuoteRequestCancelAction;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class MyQuoteRequestUpdateActions extends TypedCollection
{
    #[Discriminator('action', ['cancelQuoteRequest' => MyQuoteRequestCancelAction::class])]
    protected MyQuoteRequestCancelAction $type;
}
