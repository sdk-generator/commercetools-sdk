<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class RecurringOrderSetOrderSkipConfigurationAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['Counter' => CounterDraft::class])]
    public CounterDraft $skipConfigurationInputDraft;

    public string $updatedExpiresAt;
}
