<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Identifies a tool that can be enabled on an MCP Server.
 * For more information about the functions of each tool, see [Commerce MCP Server tools](/dev-tooling/mcp/commerce-mcp#available-tools).
 *
 * Used by:
 * - McpServerTool
 */
enum ToolEnum: string
{
    case All = 'all';
    case CreateApplications = 'create_applications';
    case CreateAttributeGroups = 'create_attribute_groups';
    case CreateBulk = 'create_bulk';
    case CreateBusinessUnits = 'create_business_units';
    case CreateCartDiscounts = 'create_cart_discounts';
    case CreateCarts = 'create_carts';
    case CreateCategories = 'create_categories';
    case CreateChannels = 'create_channels';
    case CreateCustomObjects = 'create_custom_objects';
    case CreateCustomerGroups = 'create_customer_groups';
    case CreateCustomers = 'create_customers';
    case CreateDiscountCodes = 'create_discount_codes';
    case CreateExtensions = 'create_extensions';
    case CreateInventory = 'create_inventory';
    case CreateOrders = 'create_orders';
    case CreatePaymentIntegrations = 'create_payment_integrations';
    case CreatePaymentMethods = 'create_payment_methods';
    case CreatePayments = 'create_payments';
    case CreateProductDiscounts = 'create_product_discounts';
    case CreateProductSelections = 'create_product_selections';
    case CreateProductTailoring = 'create_product_tailoring';
    case CreateProductTypes = 'create_product_types';
    case CreateProducts = 'create_products';
    case CreateQuoteRequests = 'create_quote_requests';
    case CreateQuotes = 'create_quotes';
    case CreateRecurringOrders = 'create_recurring_orders';
    case CreateReviews = 'create_reviews';
    case CreateShippingMethods = 'create_shipping_methods';
    case CreateShoppingLists = 'create_shopping_lists';
    case CreateStagedQuotes = 'create_staged_quotes';
    case CreateStandalonePrices = 'create_standalone_prices';
    case CreateStates = 'create_states';
    case CreateStores = 'create_stores';
    case CreateSubscriptions = 'create_subscriptions';
    case CreateTaxCategories = 'create_tax_categories';
    case CreateTransactions = 'create_transactions';
    case CreateTypes = 'create_types';
    case CreateZones = 'create_zones';
    case ReadAll = 'read_all';
    case ReadApplications = 'read_applications';
    case ReadAttributeGroups = 'read_attribute_groups';
    case ReadBusinessUnits = 'read_business_units';
    case ReadCartDiscounts = 'read_cart_discounts';
    case ReadCarts = 'read_carts';
    case ReadCategories = 'read_categories';
    case ReadChannels = 'read_channels';
    case ReadCustomObjects = 'read_custom_objects';
    case ReadCustomerGroups = 'read_customer_groups';
    case ReadCustomerSearch = 'read_customer_search';
    case ReadCustomers = 'read_customers';
    case ReadDiscountCodes = 'read_discount_codes';
    case ReadExtensions = 'read_extensions';
    case ReadInventory = 'read_inventory';
    case ReadMessages = 'read_messages';
    case ReadOrders = 'read_orders';
    case ReadPaymentIntegrations = 'read_payment_integrations';
    case ReadPaymentMethods = 'read_payment_methods';
    case ReadPayments = 'read_payments';
    case ReadProductDiscounts = 'read_product_discounts';
    case ReadProductProjections = 'read_product_projections';
    case ReadProductSearch = 'read_product_search';
    case ReadProductSelections = 'read_product_selections';
    case ReadProductTailoring = 'read_product_tailoring';
    case ReadProductTypes = 'read_product_types';
    case ReadProducts = 'read_products';
    case ReadProject = 'read_project';
    case ReadQuoteRequests = 'read_quote_requests';
    case ReadQuotes = 'read_quotes';
    case ReadRecurringOrders = 'read_recurring_orders';
    case ReadReviews = 'read_reviews';
    case ReadShippingMethods = 'read_shipping_methods';
    case ReadShoppingLists = 'read_shopping_lists';
    case ReadStagedQuotes = 'read_staged_quotes';
    case ReadStandalonePrices = 'read_standalone_prices';
    case ReadStates = 'read_states';
    case ReadStores = 'read_stores';
    case ReadSubscriptions = 'read_subscriptions';
    case ReadTaxCategories = 'read_tax_categories';
    case ReadTransactions = 'read_transactions';
    case ReadTypes = 'read_types';
    case ReadZones = 'read_zones';
    case ReplicateCarts = 'replicate_carts';
    case UpdateApplications = 'update_applications';
    case UpdateAttributeGroups = 'update_attribute_groups';
    case UpdateBulk = 'update_bulk';
    case UpdateBusinessUnits = 'update_business_units';
    case UpdateCartDiscounts = 'update_cart_discounts';
    case UpdateCarts = 'update_carts';
    case UpdateCategories = 'update_categories';
    case UpdateChannels = 'update_channels';
    case UpdateCustomObjects = 'update_custom_objects';
    case UpdateCustomerGroups = 'update_customer_groups';
    case UpdateCustomers = 'update_customers';
    case UpdateDiscountCodes = 'update_discount_codes';
    case UpdateExtensions = 'update_extensions';
    case UpdateInventory = 'update_inventory';
    case UpdateOrders = 'update_orders';
    case UpdatePaymentIntegrations = 'update_payment_integrations';
    case UpdatePaymentIntents = 'update_payment_intents';
    case UpdatePaymentMethods = 'update_payment_methods';
    case UpdatePayments = 'update_payments';
    case UpdateProductDiscounts = 'update_product_discounts';
    case UpdateProductSelections = 'update_product_selections';
    case UpdateProductTailoring = 'update_product_tailoring';
    case UpdateProductTypes = 'update_product_types';
    case UpdateProducts = 'update_products';
    case UpdateProject = 'update_project';
    case UpdateQuoteRequests = 'update_quote_requests';
    case UpdateQuotes = 'update_quotes';
    case UpdateRecurringOrders = 'update_recurring_orders';
    case UpdateReviews = 'update_reviews';
    case UpdateShippingMethods = 'update_shipping_methods';
    case UpdateShoppingLists = 'update_shopping_lists';
    case UpdateStagedQuotes = 'update_staged_quotes';
    case UpdateStandalonePrices = 'update_standalone_prices';
    case UpdateStates = 'update_states';
    case UpdateStores = 'update_stores';
    case UpdateSubscriptions = 'update_subscriptions';
    case UpdateTaxCategories = 'update_tax_categories';
    case UpdateTypes = 'update_types';
    case UpdateZones = 'update_zones';
}
