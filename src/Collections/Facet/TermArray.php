<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Facet;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Facet\Term> */
final class TermArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Facet\Term::class;
}
