<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class UpdateActionsFailedError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'extensionErrors',
        'message',
    ];

    /**
     * Additional errors related to the API Extension.
     */
    public \CommercetoolsSDK\Collections\Extension\ErrorArray $extensionErrors;
    /**
     * Any information that should be returned to the API caller.
     */
    public \stdClass $extensionExtraInfo;
    public \CommercetoolsSDK\DTOs\LocalizedString $localizedMessage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'extensionErrors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->extensionErrors = new \CommercetoolsSDK\Collections\Extension\ErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Extension\Error::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
