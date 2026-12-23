<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\MyQuoteRequestUpdateAction\Option1;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class MyQuoteRequestUpdateActions extends TypedCollection
{
    #[Discriminator('action', ['cancelQuoteRequest' => Option1::class])]
    protected Option1 $type;
}
