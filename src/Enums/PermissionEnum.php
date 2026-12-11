<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Permissions grant granular access to [Approval Rules](ctp:api:type:ApprovalRule), [Approval Flows](ctp:api:type:ApprovalFlow), [Business Units](ctp:api:type:BusinessUnit), [Carts](ctp:api:type:Cart), [Orders](ctp:api:type:Order), [Quotes](ctp:api:type:Quote), [Quote Requests](ctp:api:type:QuoteRequest), and [Shopping Lists](ctp:api:type:ShoppingList).
 *
 * Used by:
 * - Permission
 */
enum PermissionEnum: string
{
    case AcceptMyQuotes = 'AcceptMyQuotes';
    case AcceptOthersQuotes = 'AcceptOthersQuotes';
    case AddChildUnits = 'AddChildUnits';
    case CreateApprovalRules = 'CreateApprovalRules';
    case CreateMyCarts = 'CreateMyCarts';
    case CreateMyOrdersFromMyCarts = 'CreateMyOrdersFromMyCarts';
    case CreateMyOrdersFromMyQuotes = 'CreateMyOrdersFromMyQuotes';
    case CreateMyQuoteRequestsFromMyCarts = 'CreateMyQuoteRequestsFromMyCarts';
    case CreateMyShoppingLists = 'CreateMyShoppingLists';
    case CreateOrdersFromOthersCarts = 'CreateOrdersFromOthersCarts';
    case CreateOrdersFromOthersQuotes = 'CreateOrdersFromOthersQuotes';
    case CreateOthersCarts = 'CreateOthersCarts';
    case CreateOthersShoppingLists = 'CreateOthersShoppingLists';
    case CreateQuoteRequestsFromOthersCarts = 'CreateQuoteRequestsFromOthersCarts';
    case DeclineMyQuotes = 'DeclineMyQuotes';
    case DeclineOthersQuotes = 'DeclineOthersQuotes';
    case DeleteMyCarts = 'DeleteMyCarts';
    case DeleteMyShoppingLists = 'DeleteMyShoppingLists';
    case DeleteOthersCarts = 'DeleteOthersCarts';
    case DeleteOthersShoppingLists = 'DeleteOthersShoppingLists';
    case ReassignMyQuotes = 'ReassignMyQuotes';
    case ReassignOthersQuotes = 'ReassignOthersQuotes';
    case RenegotiateMyQuotes = 'RenegotiateMyQuotes';
    case RenegotiateOthersQuotes = 'RenegotiateOthersQuotes';
    case UpdateApprovalFlows = 'UpdateApprovalFlows';
    case UpdateApprovalRules = 'UpdateApprovalRules';
    case UpdateAssociates = 'UpdateAssociates';
    case UpdateBusinessUnitDetails = 'UpdateBusinessUnitDetails';
    case UpdateMyCarts = 'UpdateMyCarts';
    case UpdateMyOrders = 'UpdateMyOrders';
    case UpdateMyQuoteRequests = 'UpdateMyQuoteRequests';
    case UpdateMyShoppingLists = 'UpdateMyShoppingLists';
    case UpdateOthersCarts = 'UpdateOthersCarts';
    case UpdateOthersOrders = 'UpdateOthersOrders';
    case UpdateOthersQuoteRequests = 'UpdateOthersQuoteRequests';
    case UpdateOthersShoppingLists = 'UpdateOthersShoppingLists';
    case UpdateParentUnit = 'UpdateParentUnit';
    case ViewMyCarts = 'ViewMyCarts';
    case ViewMyOrders = 'ViewMyOrders';
    case ViewMyQuoteRequests = 'ViewMyQuoteRequests';
    case ViewMyQuotes = 'ViewMyQuotes';
    case ViewMyShoppingLists = 'ViewMyShoppingLists';
    case ViewOthersCarts = 'ViewOthersCarts';
    case ViewOthersOrders = 'ViewOthersOrders';
    case ViewOthersQuoteRequests = 'ViewOthersQuoteRequests';
    case ViewOthersQuotes = 'ViewOthersQuotes';
    case ViewOthersShoppingLists = 'ViewOthersShoppingLists';
}
