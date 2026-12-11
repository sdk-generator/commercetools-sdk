<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections\Suggest;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const array SERIALIZATION = [
        '/searchKeywords\\.[a-z]{2}(-[A-Z]{2})?/' => 'multi',
    ];

    protected const array VALIDATION = [
        'SearchKeywordsAZ2AZ2' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'limit' => [
            'maximum' => 100,
            'format' => 'int32',
        ],
    ];

    /** @var list<string>|null */
    #[\SDKGenerator\Runtime\Wire('/searchKeywords\\.[a-z]{2}(-[A-Z]{2})?/')]
    public ?array $SearchKeywordsAZ2AZ2;
    public ?bool $fuzzy;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?bool $staged;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $SearchKeywordsAZ2AZ2
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $SearchKeywordsAZ2AZ2 = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $fuzzy = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $staged = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($SearchKeywordsAZ2AZ2 !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->SearchKeywordsAZ2AZ2 = $SearchKeywordsAZ2AZ2;
        }
        if ($fuzzy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fuzzy = $fuzzy;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($staged !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->staged = $staged;
        }
        $this->validateLevel('request');
    }
}
