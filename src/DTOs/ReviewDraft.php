<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class ReviewDraft extends DTO
{
    public string $authorName;

    public CustomFieldsDraft $custom;

    public CustomerResourceIdentifier $customer;

    public string $key;

    public string $locale;

    #[Format('int32'), Range(min: -100, max: 100)]
    public int $rating;

    public StateResourceIdentifier $state;

    public stdClass $target;

    public string $text;

    public string $title;

    public string $uniquenessValue;
}
