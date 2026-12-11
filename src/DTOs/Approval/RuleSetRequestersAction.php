<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class RuleSetRequestersAction extends \CommercetoolsSDK\DTOs\Approval\RuleUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'requesters',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New requesters to set for the Approval Rule.
     */
    public \CommercetoolsSDK\Collections\Rule\RequesterDraftArray $requesters;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'requesters' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->requesters = new \CommercetoolsSDK\Collections\Rule\RequesterDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Rule\RequesterDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
