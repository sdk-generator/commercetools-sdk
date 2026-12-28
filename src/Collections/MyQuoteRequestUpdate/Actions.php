<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\MyQuoteRequestUpdate;

use \CommercetoolsSDK\DTOs\MyQuoteRequestUpdateAction\Option1;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['cancelQuoteRequest' => Option1::class])]
    protected Option1 $type;
}
