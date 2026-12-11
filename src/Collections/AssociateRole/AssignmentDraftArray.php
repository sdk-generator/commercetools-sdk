<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AssociateRole;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\AssociateRole\AssignmentDraft> */
final class AssignmentDraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\AssociateRole\AssignmentDraft::class;
}
