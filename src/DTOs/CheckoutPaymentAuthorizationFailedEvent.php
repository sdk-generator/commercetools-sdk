<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{CheckoutPaymentAuthorizationFailedEventResourceType, EventType};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class CheckoutPaymentAuthorizationFailedEvent extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public CheckoutMessagePaymentsPayloadBaseData $data;

    #[Required]
    public string $id;

    #[Wire('notificationType')]
    public const string NOTIFICATIONTYPE = 'Event';

    #[Required]
    public CheckoutPaymentAuthorizationFailedEventResourceType $resourceType;

    #[Required]
    public EventType $type;
}
