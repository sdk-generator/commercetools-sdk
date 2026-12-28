<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnitPagedQueryResponse;

use \CommercetoolsSDK\DTOs\{Company, Division};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    #[Discriminator('unitType', ['Company' => Company::class, 'Division' => Division::class])]
    protected Company|Division $type;
}
