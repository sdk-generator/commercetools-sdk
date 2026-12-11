<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * The `data` payload of all related order event messages.
 */
final class CheckoutMessageOrderPayloadBaseData extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cart',
        'errors',
        'payments',
        'projectKey',
    ];

    public \CommercetoolsSDK\DTOs\Cart\Reference $cart;
    /**
     * Errors associated with the order event.
     */
    public \CommercetoolsSDK\Collections\ErrorObjectArray $errors;
    /**
     * The [Payments](ctp:api:type:Payment) on which the change or action was performed.
     */
    public \CommercetoolsSDK\Collections\Payment\ReferenceArray $payments;
    /**
     * `key` of the [Project](ctp:api:type:Project) where the order would belong to.
     */
    public string $projectKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \CommercetoolsSDK\Collections\ErrorObjectArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ErrorObject::class)) : parent::assignMember($name, $value),
            'projectKey' => is_string($value) ? $this->projectKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
