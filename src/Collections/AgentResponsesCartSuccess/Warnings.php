<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AgentResponsesCartSuccess;

use \CommercetoolsSDK\DTOs\{
    AgentFileNotProcessedWarning, AgentProductsNotFoundWarning, CannotChangeReservationExpiryWarning,
    CannotCreateReservationWarning, CannotUpdateReservationWarning, ImageProcessingOngoingWarning,
    StoreSettingOngoingWarning
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Warnings extends TypedCollection
{
    #[Discriminator('code', ['CannotChangeReservationExpiry' => CannotChangeReservationExpiryWarning::class, 'CannotCreateReservation' => CannotCreateReservationWarning::class, 'CannotUpdateReservation' => CannotUpdateReservationWarning::class, 'FileNotProcessed' => AgentFileNotProcessedWarning::class, 'ImageProcessingOngoing' => ImageProcessingOngoingWarning::class, 'ProductsNotFound' => AgentProductsNotFoundWarning::class, 'StoreSettingOngoing' => StoreSettingOngoingWarning::class])]
    protected AgentFileNotProcessedWarning|AgentProductsNotFoundWarning|CannotChangeReservationExpiryWarning|CannotCreateReservationWarning|CannotUpdateReservationWarning|ImageProcessingOngoingWarning|StoreSettingOngoingWarning $type;
}
