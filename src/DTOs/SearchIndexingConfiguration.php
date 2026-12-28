<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SearchIndexingConfiguration extends DTO
{
    public SearchIndexingConfigurationValues $businessUnits;

    public SearchIndexingConfigurationValues $customers;

    public SearchIndexingConfigurationValues $orders;

    public SearchIndexingConfigurationValues $products;

    public SearchIndexingConfigurationValues $productsSearch;
}
