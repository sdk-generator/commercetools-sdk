<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amountPlanned',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Money $amountAuthorized;
    public \CommercetoolsSDK\DTOs\Money $amountPaid;
    public \CommercetoolsSDK\DTOs\Money $amountPlanned;
    public \CommercetoolsSDK\DTOs\Money $amountRefunded;
    /**
     * [Anonymous session](ctp:api:type:AnonymousSession) associated with the Payment.
     */
    public string $anonymousId;
    /**
     * Deprecated because this field is of little practical value, as it is either not reliably known, or the authorization time is fixed for a PSP.
     */
    public string $authorizedUntil;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\Customer\ResourceIdentifier $customer;
    /**
     * Additional identifier for external systems like customer relationship management (CRM) or enterprise resource planning (ERP).
     */
    public string $externalId;
    /**
     * Identifier used by the payment service that processes the Payment (for example, a PSP).
     * The combination of `interfaceId` and the `paymentInterface` field on [PaymentMethodInfo](ctp:api:type:PaymentMethodInfo) must be unique.
     * Once set, it cannot be changed.
     */
    public string $interfaceId;
    /**
     * Represents information exchange with the payment service, for example, a PSP. An interaction may be a request sent, or a response or notification received from the payment service.
     */
    public \CommercetoolsSDK\Collections\Custom\FieldsDraftArray $interfaceInteractions;
    /**
     * User-defined unique identifier for the Payment.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Payment\MethodInfoDraft $paymentMethodInfo;
    public \CommercetoolsSDK\DTOs\Payment\StatusDraft $paymentStatus;
    /**
     * Financial transactions of the Payment. Each Transaction has a [TransactionType](ctp:api:type:TransactionType) and a [TransactionState](ctp:api:type:TransactionState).
     */
    public \CommercetoolsSDK\Collections\Transaction\DraftArray $transactions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amountAuthorized' => $value instanceof \stdClass ? $this->amountAuthorized = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'amountPaid' => $value instanceof \stdClass ? $this->amountPaid = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'amountPlanned' => $value instanceof \stdClass ? $this->amountPlanned = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'amountRefunded' => $value instanceof \stdClass ? $this->amountRefunded = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'authorizedUntil' => is_string($value) ? $this->authorizedUntil = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            'interfaceId' => is_string($value) ? $this->interfaceId = $value : parent::assignMember($name, $value),
            'interfaceInteractions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->interfaceInteractions = new \CommercetoolsSDK\Collections\Custom\FieldsDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\FieldsDraft::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'paymentMethodInfo' => $value instanceof \stdClass ? $this->paymentMethodInfo = new \CommercetoolsSDK\DTOs\Payment\MethodInfoDraft($value) : parent::assignMember($name, $value),
            'paymentStatus' => $value instanceof \stdClass ? $this->paymentStatus = new \CommercetoolsSDK\DTOs\Payment\StatusDraft($value) : parent::assignMember($name, $value),
            'transactions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->transactions = new \CommercetoolsSDK\Collections\Transaction\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Transaction\Draft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
