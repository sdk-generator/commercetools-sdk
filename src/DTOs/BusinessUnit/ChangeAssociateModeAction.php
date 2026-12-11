<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class ChangeAssociateModeAction extends \CommercetoolsSDK\DTOs\BusinessUnit\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'associateMode',
        'makeInheritedAssociatesExplicit',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\ApprovalRuleModeEnum $associateMode;
    /**
     * Whether all inherited Associates are converted to explicit Associates during a change to `associateMode="Explicit"`.
     */
    public bool $makeInheritedAssociatesExplicit;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associateMode' => is_string($value) ? $this->associateMode = \CommercetoolsSDK\Enums\ApprovalRuleModeEnum::from($value) : parent::assignMember($name, $value),
            'makeInheritedAssociatesExplicit' => is_bool($value) ? $this->makeInheritedAssociatesExplicit = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
