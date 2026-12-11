<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AssociateRole;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\AssociateRole\Assignment> */
final class AssignmentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\AssociateRole\Assignment::class;
}
