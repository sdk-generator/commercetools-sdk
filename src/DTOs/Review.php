<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class Review extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public string $authorName;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public CustomerReference $customer;

    #[Required]
    public bool $includedInStatistics;

    public string $key;

    public LastModifiedBy $lastModifiedBy;

    public string $locale;

    #[Format('int32'), Range(min: -100, max: 100)]
    public int $rating;

    public StateReference $state;

    public stdClass $target;

    public string $text;

    public string $title;

    public string $uniquenessValue;
}
