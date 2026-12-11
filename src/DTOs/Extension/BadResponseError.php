<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class BadResponseError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'extensionErrors',
        'extensionId',
        'message',
    ];

    /**
     * The response body returned by the Extension.
     */
    public string $extensionBody;
    /**
     * Additional errors related to the API Extension.
     */
    public \CommercetoolsSDK\Collections\Extension\ErrorArray $extensionErrors;
    /**
     * Any information that should be returned to the API caller.
     */
    public \stdClass $extensionExtraInfo;
    /**
     * Unique identifier of the Extension.
     */
    public string $extensionId;
    /**
     * User-defined unique identifier of the Extension.
     */
    public string $extensionKey;
    /**
     * Http status code returned by the Extension.
     */
    public int $extensionStatusCode;
    public \CommercetoolsSDK\DTOs\LocalizedString $localizedMessage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'extensionBody' => is_string($value) ? $this->extensionBody = $value : parent::assignMember($name, $value),
            'extensionErrors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->extensionErrors = new \CommercetoolsSDK\Collections\Extension\ErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Extension\Error::class)) : parent::assignMember($name, $value),
            'extensionId' => is_string($value) ? $this->extensionId = $value : parent::assignMember($name, $value),
            'extensionKey' => is_string($value) ? $this->extensionKey = $value : parent::assignMember($name, $value),
            'extensionStatusCode' => is_int($value) ? $this->extensionStatusCode = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
