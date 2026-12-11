<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Payment extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'amountPlanned',
        'createdAt',
        'id',
        'interfaceInteractions',
        'lastModifiedAt',
        'paymentMethodInfo',
        'paymentStatus',
        'transactions',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\TypedMoney $amountAuthorized;
    public \CommercetoolsSDK\DTOs\TypedMoney $amountPaid;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $amountPlanned;
    public \CommercetoolsSDK\DTOs\TypedMoney $amountRefunded;
    /**
     * [Anonymous session](ctp:api:type:AnonymousSession) associated with the Payment.
     */
    public string $anonymousId;
    /**
     * Deprecated because this field is of little practical value, as it is either not reliably known, or the authorization time is fixed for a PSP.
     */
    public string $authorizedUntil;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    /**
     * Additional identifier for external systems like customer relationship management (CRM) or enterprise resource planning (ERP).
     */
    public string $externalId;
    /**
     * Identifier used by the payment service that processes the Payment (for example, a PSP).
     * The combination of `interfaceId` and the `paymentInterface` field on [PaymentMethodInfo](ctp:api:type:PaymentMethodInfo) must be unique.
     */
    public string $interfaceId;
    /**
     * Represents information exchange with the payment service, for example, a PSP. An interaction may be a request sent, or a response or notification received from the payment service.
     */
    public \CommercetoolsSDK\Collections\Custom\FieldsArray $interfaceInteractions;
    /**
     * User-defined unique identifier of the Payment.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\Payment\MethodInfo $paymentMethodInfo;
    public \CommercetoolsSDK\DTOs\Payment\Status $paymentStatus;
    /**
     * Financial transactions of the Payment. Each Transaction has a [TransactionType](ctp:api:type:TransactionType) and a [TransactionState](ctp:api:type:TransactionState).
     */
    public \CommercetoolsSDK\Collections\TransactionArray $transactions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amountPlanned' => $value instanceof \stdClass ? $this->amountPlanned = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'authorizedUntil' => is_string($value) ? $this->authorizedUntil = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            'interfaceId' => is_string($value) ? $this->interfaceId = $value : parent::assignMember($name, $value),
            'interfaceInteractions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->interfaceInteractions = new \CommercetoolsSDK\Collections\Custom\FieldsArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\Fields::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'paymentMethodInfo' => $value instanceof \stdClass ? $this->paymentMethodInfo = new \CommercetoolsSDK\DTOs\Payment\MethodInfo($value) : parent::assignMember($name, $value),
            'paymentStatus' => $value instanceof \stdClass ? $this->paymentStatus = new \CommercetoolsSDK\DTOs\Payment\Status($value) : parent::assignMember($name, $value),
            'transactions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->transactions = new \CommercetoolsSDK\Collections\TransactionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Transaction::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
