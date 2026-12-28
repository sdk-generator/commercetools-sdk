# commercetools SDK for PHP: operations

## DTO imports

In the Runtime 4 preview, named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Cart`](../src/DTOs/Cart.php) in this SDK.

```php
use \CommercetoolsSDK\DTOs\Cart;
```

## Enum example

For [`Cart`](../src/DTOs/Cart.php), check that `origin` is set before comparing it with [`CartOrigin`](../src/Enums/CartOrigin.php). The following Runtime 4 example uses the wire value `Customer`.

```php
use \CommercetoolsSDK\Enums\CartOrigin;

$matches = isset($record->origin) && $record->origin === CartOrigin::Customer;
```

## Runtime 4 preview

Supply your region's API URL and token endpoint. The token needs only one accepted scope for this operation. This example requests `view_categories` for the selected project.

```php
use \CommercetoolsSDK\Api\ByProjectKey\CategoriesApi;
use \SDKClient\Authentication\{Bearer, Security};
use \SDKClient\Authentication\OAuth2\ClientCredentials;
use \SDKRuntime\Connector;

$provider = new ClientCredentials(
    $tokenUrl,
    $clientId,
    $clientSecret,
    scopes: ['view_categories:' . $projectKey],
);
$connector = new Connector(
    $apiUrl,
    http_errors: true,
    security: new Security(['oauth_2_0' => new Bearer($provider)]),
);

$categories = CategoriesApi::getByProjectKey($projectKey, connector: $connector);
```

Extension validation uses `manage_extensions` for the project. The [extension test](../Tests/ExtensionValidateTest.php) builds an `ExtensionDraft` and checks the outgoing HTTP destination and trigger.

## Runtime 3 operation index

829 operations. Call the listed static methods after configuring the SDK. With an explicit connection, use the matching class under `CommercetoolsSDK\Resources` through `$client->resource()`. Routes with several placeholders use a generated path group. See the [category example](../README.md#quick-start).

| Operation | HTTP | Path | Call |
| --- | --- | --- | --- |
| Get Project | GET | `/{projectKey}` | `RootResource::getByProjectKey()` |
| Check if Project exists | HEAD | `/{projectKey}` | `RootResource::headByProjectKey()` |
| Update Project | POST | `/{projectKey}` | `RootResource::postByProjectKey()` |
| Create Cart, Quote Request, or Shopping List from Unstructured Input | POST | `/{projectKey}/agents/intake/v1/responses` | `ByProjectKey\Agents\Intake\V1\Responses::post()` |
| Query ApiClients | GET | `/{projectKey}/api-clients` | `ByProjectKey\ApiClients::get()` |
| Check if ApiClient exists by Query Predicate | HEAD | `/{projectKey}/api-clients` | `ByProjectKey\ApiClients::head()` |
| Create ApiClient | POST | `/{projectKey}/api-clients` | `ByProjectKey\ApiClients::post()` |
| Delete ApiClient by ID | DELETE | `/{projectKey}/api-clients/{ID}` | `ByProjectKey\ApiClients::deleteByID()` |
| Get ApiClient by ID | GET | `/{projectKey}/api-clients/{ID}` | `ByProjectKey\ApiClients::getByID()` |
| Check if ApiClient exists by ID | HEAD | `/{projectKey}/api-clients/{ID}` | `ByProjectKey\ApiClients::headByID()` |
| Query BusinessUnits as Associate | GET | `/{projectKey}/as-associate/{associateId}/business-units` | `ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::get()` |
| Check if BusinessUnit exists by Query Predicate as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/business-units` | `ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::head()` |
| Create BusinessUnit as Associate | POST | `/{projectKey}/as-associate/{associateId}/business-units` | `ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::post()` |
| Get BusinessUnit by Key as Associate | GET | `/{projectKey}/as-associate/{associateId}/business-units/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey::get()` |
| Check if BusinessUnit exists by Key as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/business-units/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey::head()` |
| Update BusinessUnit by Key as Associate | POST | `/{projectKey}/as-associate/{associateId}/business-units/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey::post()` |
| Get BusinessUnit by ID as Associate | GET | `/{projectKey}/as-associate/{associateId}/business-units/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::getByID()` |
| Check if BusinessUnit exists by ID as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/business-units/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::headByID()` |
| Update BusinessUnit by ID as Associate | POST | `/{projectKey}/as-associate/{associateId}/business-units/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::postByID()` |
| Query ApprovalFlows in BusinessUnit | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-flows` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows::get()` |
| Get ApprovalFlow in BusinessUnit | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-flows/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows::getByID()` |
| Update ApprovalFlow in BusinessUnit | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-flows/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows::postByID()` |
| Query ApprovalRules in BusinessUnit | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules::get()` |
| Create ApprovalRule in BusinessUnit | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules::post()` |
| Get ApprovalRule in BusinessUnit by Key | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey::get()` |
| Update ApprovalRule in BusinessUnit by Key | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey::post()` |
| Get ApprovalRule in BusinessUnit by ID | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules::getByID()` |
| Update ApprovalRule in BusinessUnit by ID | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules::postByID()` |
| Query Carts in BusinessUnit as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::get()` |
| Check if Cart exists in BusinessUnit by Query Predicate as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::head()` |
| Create Cart in BusinessUnit as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::post()` |
| Delete Cart in BusinessUnit by Key as Associate | DELETE | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey::delete()` |
| Get Cart in BusinessUnit by Key as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey::get()` |
| Check if Cart exists in BusinessUnit by Key as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey::head()` |
| Update Cart in BusinessUnit by Key as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey::post()` |
| Replicate Cart in BusinessUnit as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/replicate` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\Replicate::post()` |
| Delete Cart in BusinessUnit by ID as Associate | DELETE | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::deleteByID()` |
| Get Cart in BusinessUnit by ID as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::getByID()` |
| Check if Cart exists in BusinessUnit by ID as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::headByID()` |
| Update Cart in BusinessUnit by ID as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::postByID()` |
| Query Orders in BusinessUnit as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::get()` |
| Check if Order exists in BusinessUnit by Query Predicate as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::head()` |
| Create Order in BusinessUnit from Cart as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::post()` |
| Get Order in BusinessUnit by OrderNumber as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/order-number={orderNumber}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\OrderNumberOrderNumber::get()` |
| Check if Order exists in BusinessUnit by OrderNumber as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/order-number={orderNumber}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\OrderNumberOrderNumber::head()` |
| Update Order in BusinessUnit by OrderNumber as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/order-number={orderNumber}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\OrderNumberOrderNumber::post()` |
| Create Order in BusinessUnit from Quote as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/quotes` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\Quotes::post()` |
| Get Order in BusinessUnit by ID as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::getByID()` |
| Check if Order exists in BusinessUnit by ID as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::headByID()` |
| Update Order in BusinessUnit by ID as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::postByID()` |
| Query QuoteRequests in BusinessUnit as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::get()` |
| Check if QuoteRequest exists in BusinessUnit by Query Predicate as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::head()` |
| Create QuoteRequest in BusinessUnit as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::post()` |
| Get QuoteRequest in BusinessUnit by Key as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey::get()` |
| Check if QuoteRequest exists in BusinessUnit by Key as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey::head()` |
| Update QuoteRequest in BusinessUnit by Key as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey::post()` |
| Get QuoteRequest in BusinessUnit by ID as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::getByID()` |
| Check if QuoteRequest exists in BusinessUnit by ID as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::headByID()` |
| Update QuoteRequest in BusinessUnit by ID as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::postByID()` |
| Query Quotes in BusinessUnit as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Quotes::get()` |
| Check if Quote exists in BusinessUnit by Query Predicate as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Quotes::head()` |
| Get Quote in BusinessUnit by Key as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Quotes\KeyKey::get()` |
| Check if Quote exists in BusinessUnit by Key as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Quotes\KeyKey::head()` |
| Update Quote in BusinessUnit by Key as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Quotes\KeyKey::post()` |
| Get Quote in BusinessUnit by ID as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Quotes::getByID()` |
| Check if Quote exists in BusinessUnit by ID as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Quotes::headByID()` |
| Update Quote in BusinessUnit by ID as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quotes/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Quotes::postByID()` |
| Query ShoppingLists in BusinessUnit as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists::get()` |
| Check if ShoppingList exists in BusinessUnit by Query Predicate as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists::head()` |
| Create ShoppingList in BusinessUnit as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists::post()` |
| Delete ShoppingList in BusinessUnit by Key as Associate | DELETE | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists\KeyKey::delete()` |
| Get ShoppingList in BusinessUnit by Key as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists\KeyKey::get()` |
| Check if ShoppingList exists in BusinessUnit by Key as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists\KeyKey::head()` |
| Update ShoppingList in BusinessUnit by Key as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/key={key}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists\KeyKey::post()` |
| Delete ShoppingList in BusinessUnit by ID as Associate | DELETE | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists::deleteByID()` |
| Get ShoppingList in BusinessUnit by ID as Associate | GET | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists::getByID()` |
| Check if ShoppingList exists in BusinessUnit by ID as Associate | HEAD | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists::headByID()` |
| Update ShoppingList in BusinessUnit by ID as Associate | POST | `/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/shopping-lists/{ID}` | `ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists::postByID()` |
| Query AssociateRoles | GET | `/{projectKey}/associate-roles` | `ByProjectKey\AssociateRoles::get()` |
| Check if AssociateRole exists by Query Predicate | HEAD | `/{projectKey}/associate-roles` | `ByProjectKey\AssociateRoles::head()` |
| Create AssociateRole | POST | `/{projectKey}/associate-roles` | `ByProjectKey\AssociateRoles::post()` |
| Delete AssociateRole by Key | DELETE | `/{projectKey}/associate-roles/key={key}` | `ByProjectKey\AssociateRoles\KeyKey::delete()` |
| Get AssociateRole by Key | GET | `/{projectKey}/associate-roles/key={key}` | `ByProjectKey\AssociateRoles\KeyKey::get()` |
| Check if AssociateRole exists by Key | HEAD | `/{projectKey}/associate-roles/key={key}` | `ByProjectKey\AssociateRoles\KeyKey::head()` |
| Update AssociateRole by Key | POST | `/{projectKey}/associate-roles/key={key}` | `ByProjectKey\AssociateRoles\KeyKey::post()` |
| Delete AssociateRole by ID | DELETE | `/{projectKey}/associate-roles/{ID}` | `ByProjectKey\AssociateRoles::deleteByID()` |
| Get AssociateRole by ID | GET | `/{projectKey}/associate-roles/{ID}` | `ByProjectKey\AssociateRoles::getByID()` |
| Check if AssociateRole exists by ID | HEAD | `/{projectKey}/associate-roles/{ID}` | `ByProjectKey\AssociateRoles::headByID()` |
| Update AssociateRole by ID | POST | `/{projectKey}/associate-roles/{ID}` | `ByProjectKey\AssociateRoles::postByID()` |
| Query AttributeGroups | GET | `/{projectKey}/attribute-groups` | `ByProjectKey\AttributeGroups::get()` |
| Check if AttributeGroup exists by Query Predicate | HEAD | `/{projectKey}/attribute-groups` | `ByProjectKey\AttributeGroups::head()` |
| Create AttributeGroup | POST | `/{projectKey}/attribute-groups` | `ByProjectKey\AttributeGroups::post()` |
| Delete AttributeGroup by Key | DELETE | `/{projectKey}/attribute-groups/key={key}` | `ByProjectKey\AttributeGroups\KeyKey::delete()` |
| Get AttributeGroup by Key | GET | `/{projectKey}/attribute-groups/key={key}` | `ByProjectKey\AttributeGroups\KeyKey::get()` |
| Check if AttributeGroup exists by Key | HEAD | `/{projectKey}/attribute-groups/key={key}` | `ByProjectKey\AttributeGroups\KeyKey::head()` |
| Update AttributeGroup by Key | POST | `/{projectKey}/attribute-groups/key={key}` | `ByProjectKey\AttributeGroups\KeyKey::post()` |
| Delete AttributeGroup by ID | DELETE | `/{projectKey}/attribute-groups/{ID}` | `ByProjectKey\AttributeGroups::deleteByID()` |
| Get AttributeGroup by ID | GET | `/{projectKey}/attribute-groups/{ID}` | `ByProjectKey\AttributeGroups::getByID()` |
| Check if AttributeGroup exists by ID | HEAD | `/{projectKey}/attribute-groups/{ID}` | `ByProjectKey\AttributeGroups::headByID()` |
| Update AttributeGroup by ID | POST | `/{projectKey}/attribute-groups/{ID}` | `ByProjectKey\AttributeGroups::postByID()` |
| Query BusinessUnits | GET | `/{projectKey}/business-units` | `ByProjectKey\BusinessUnits::get()` |
| Check if BusinessUnit exists by Query Predicate | HEAD | `/{projectKey}/business-units` | `ByProjectKey\BusinessUnits::head()` |
| Create BusinessUnit | POST | `/{projectKey}/business-units` | `ByProjectKey\BusinessUnits::post()` |
| Delete BusinessUnit by Key | DELETE | `/{projectKey}/business-units/key={key}` | `ByProjectKey\BusinessUnits\KeyKey::delete()` |
| Get BusinessUnit by Key | GET | `/{projectKey}/business-units/key={key}` | `ByProjectKey\BusinessUnits\KeyKey::get()` |
| Check if BusinessUnit exists by Key | HEAD | `/{projectKey}/business-units/key={key}` | `ByProjectKey\BusinessUnits\KeyKey::head()` |
| Update BusinessUnit by Key | POST | `/{projectKey}/business-units/key={key}` | `ByProjectKey\BusinessUnits\KeyKey::post()` |
| Get Associate in BusinessUnit by Key | GET | `/{projectKey}/business-units/key={key}/associates/{associateId}` | `ByProjectKey\BusinessUnits\KeyKey\Associates::getByAssociateId()` |
| Check if Business Unit Search index exists | HEAD | `/{projectKey}/business-units/search` | `ByProjectKey\BusinessUnits\Search::head()` |
| Search Business Units | POST | `/{projectKey}/business-units/search` | `ByProjectKey\BusinessUnits\Search::post()` |
| Get indexing status of Business Unit Search | GET | `/{projectKey}/business-units/search/indexing-status` | `ByProjectKey\BusinessUnits\Search\IndexingStatus::get()` |
| Delete BusinessUnit by ID | DELETE | `/{projectKey}/business-units/{ID}` | `ByProjectKey\BusinessUnits::deleteByID()` |
| Get BusinessUnit by ID | GET | `/{projectKey}/business-units/{ID}` | `ByProjectKey\BusinessUnits::getByID()` |
| Check if BusinessUnit exists by ID | HEAD | `/{projectKey}/business-units/{ID}` | `ByProjectKey\BusinessUnits::headByID()` |
| Update BusinessUnit by ID | POST | `/{projectKey}/business-units/{ID}` | `ByProjectKey\BusinessUnits::postByID()` |
| Get Associate in BusinessUnit by ID | GET | `/{projectKey}/business-units/{businessUnitId}/associates/{associateId}` | `ByProjectKey\BusinessUnits\ByBusinessUnitId\Associates::getByAssociateId()` |
| Query CartDiscounts | GET | `/{projectKey}/cart-discounts` | `ByProjectKey\CartDiscounts::get()` |
| Check if CartDiscount exists by Query Predicate | HEAD | `/{projectKey}/cart-discounts` | `ByProjectKey\CartDiscounts::head()` |
| Create CartDiscount | POST | `/{projectKey}/cart-discounts` | `ByProjectKey\CartDiscounts::post()` |
| Delete CartDiscount by Key | DELETE | `/{projectKey}/cart-discounts/key={key}` | `ByProjectKey\CartDiscounts\KeyKey::delete()` |
| Get CartDiscount by Key | GET | `/{projectKey}/cart-discounts/key={key}` | `ByProjectKey\CartDiscounts\KeyKey::get()` |
| Check if CartDiscount exists by Key | HEAD | `/{projectKey}/cart-discounts/key={key}` | `ByProjectKey\CartDiscounts\KeyKey::head()` |
| Update CartDiscount by Key | POST | `/{projectKey}/cart-discounts/key={key}` | `ByProjectKey\CartDiscounts\KeyKey::post()` |
| Delete CartDiscount by ID | DELETE | `/{projectKey}/cart-discounts/{ID}` | `ByProjectKey\CartDiscounts::deleteByID()` |
| Get CartDiscount by ID | GET | `/{projectKey}/cart-discounts/{ID}` | `ByProjectKey\CartDiscounts::getByID()` |
| Check if CartDiscount exists by ID | HEAD | `/{projectKey}/cart-discounts/{ID}` | `ByProjectKey\CartDiscounts::headByID()` |
| Update CartDiscount by ID | POST | `/{projectKey}/cart-discounts/{ID}` | `ByProjectKey\CartDiscounts::postByID()` |
| Query Carts | GET | `/{projectKey}/carts` | `ByProjectKey\Carts::get()` |
| Check if Cart exists by Query Predicate | HEAD | `/{projectKey}/carts` | `ByProjectKey\Carts::head()` |
| Create Cart | POST | `/{projectKey}/carts` | `ByProjectKey\Carts::post()` |
| Get Cart by Customer ID | GET | `/{projectKey}/carts/customer-id={customerId}` | `ByProjectKey\Carts\CustomerIdCustomerId::get()` |
| Check if Cart exists by Customer ID | HEAD | `/{projectKey}/carts/customer-id={customerId}` | `ByProjectKey\Carts\CustomerIdCustomerId::head()` |
| Merge Cart | POST | `/{projectKey}/carts/customer-id={customerId}/merge` | `ByProjectKey\Carts\CustomerIdCustomerId\Merge::post()` |
| Delete Cart by Key | DELETE | `/{projectKey}/carts/key={key}` | `ByProjectKey\Carts\KeyKey::delete()` |
| Get Cart by Key | GET | `/{projectKey}/carts/key={key}` | `ByProjectKey\Carts\KeyKey::get()` |
| Check if Cart exists by Key | HEAD | `/{projectKey}/carts/key={key}` | `ByProjectKey\Carts\KeyKey::head()` |
| Update Cart by Key | POST | `/{projectKey}/carts/key={key}` | `ByProjectKey\Carts\KeyKey::post()` |
| Replicate cart | POST | `/{projectKey}/carts/replicate` | `ByProjectKey\Carts\Replicate::post()` |
| Delete Cart by ID | DELETE | `/{projectKey}/carts/{ID}` | `ByProjectKey\Carts::deleteByID()` |
| Get Cart by ID | GET | `/{projectKey}/carts/{ID}` | `ByProjectKey\Carts::getByID()` |
| Check if Cart exists by ID | HEAD | `/{projectKey}/carts/{ID}` | `ByProjectKey\Carts::headByID()` |
| Update Cart by ID | POST | `/{projectKey}/carts/{ID}` | `ByProjectKey\Carts::postByID()` |
| Query Categories | GET | `/{projectKey}/categories` | `ByProjectKey\Categories::get()` |
| Check if Category exists by Query Predicate | HEAD | `/{projectKey}/categories` | `ByProjectKey\Categories::head()` |
| Create Category | POST | `/{projectKey}/categories` | `ByProjectKey\Categories::post()` |
| Delete Category by Key | DELETE | `/{projectKey}/categories/key={key}` | `ByProjectKey\Categories\KeyKey::delete()` |
| Get Category by Key | GET | `/{projectKey}/categories/key={key}` | `ByProjectKey\Categories\KeyKey::get()` |
| Check if Category exists by Key | HEAD | `/{projectKey}/categories/key={key}` | `ByProjectKey\Categories\KeyKey::head()` |
| Update Category by Key | POST | `/{projectKey}/categories/key={key}` | `ByProjectKey\Categories\KeyKey::post()` |
| Delete Category by ID | DELETE | `/{projectKey}/categories/{ID}` | `ByProjectKey\Categories::deleteByID()` |
| Get Category by ID | GET | `/{projectKey}/categories/{ID}` | `ByProjectKey\Categories::getByID()` |
| Check if Category exists by ID | HEAD | `/{projectKey}/categories/{ID}` | `ByProjectKey\Categories::headByID()` |
| Update Category by ID | POST | `/{projectKey}/categories/{ID}` | `ByProjectKey\Categories::postByID()` |
| Query Channels | GET | `/{projectKey}/channels` | `ByProjectKey\Channels::get()` |
| Check if Channel exists by Query Predicate | HEAD | `/{projectKey}/channels` | `ByProjectKey\Channels::head()` |
| Create Channel | POST | `/{projectKey}/channels` | `ByProjectKey\Channels::post()` |
| Delete Channel by Key | DELETE | `/{projectKey}/channels/key={key}` | `ByProjectKey\Channels\KeyKey::delete()` |
| Get Channel by Key | GET | `/{projectKey}/channels/key={key}` | `ByProjectKey\Channels\KeyKey::get()` |
| Check if Channel exists by Key | HEAD | `/{projectKey}/channels/key={key}` | `ByProjectKey\Channels\KeyKey::head()` |
| Update Channel by Key | POST | `/{projectKey}/channels/key={key}` | `ByProjectKey\Channels\KeyKey::post()` |
| Delete Channel by ID | DELETE | `/{projectKey}/channels/{ID}` | `ByProjectKey\Channels::deleteByID()` |
| Get Channel by ID | GET | `/{projectKey}/channels/{ID}` | `ByProjectKey\Channels::getByID()` |
| Check if Channel exists by ID | HEAD | `/{projectKey}/channels/{ID}` | `ByProjectKey\Channels::headByID()` |
| Update Channel by ID | POST | `/{projectKey}/channels/{ID}` | `ByProjectKey\Channels::postByID()` |
| Query CustomObjects | GET | `/{projectKey}/custom-objects` | `ByProjectKey\CustomObjects::get()` |
| Check if CustomObject exists by Query Predicate | HEAD | `/{projectKey}/custom-objects` | `ByProjectKey\CustomObjects::head()` |
| Create or update CustomObject | POST | `/{projectKey}/custom-objects` | `ByProjectKey\CustomObjects::post()` |
| Query CustomObjects | GET | `/{projectKey}/custom-objects/{container}` | `ByProjectKey\CustomObjects::getByContainer()` |
| Delete CustomObject by Container and Key | DELETE | `/{projectKey}/custom-objects/{container}/{key}` | `ByProjectKey\CustomObjects\ByContainer::deleteByKey()` |
| Get CustomObject by Container and Key | GET | `/{projectKey}/custom-objects/{container}/{key}` | `ByProjectKey\CustomObjects\ByContainer::getByKey()` |
| Query CustomerGroups | GET | `/{projectKey}/customer-groups` | `ByProjectKey\CustomerGroups::get()` |
| Check if CustomerGroup exists by Query Predicate | HEAD | `/{projectKey}/customer-groups` | `ByProjectKey\CustomerGroups::head()` |
| Create CustomerGroup | POST | `/{projectKey}/customer-groups` | `ByProjectKey\CustomerGroups::post()` |
| Delete CustomerGroup by Key | DELETE | `/{projectKey}/customer-groups/key={key}` | `ByProjectKey\CustomerGroups\KeyKey::delete()` |
| Get CustomerGroup by Key | GET | `/{projectKey}/customer-groups/key={key}` | `ByProjectKey\CustomerGroups\KeyKey::get()` |
| Check if CustomerGroup exists by Key | HEAD | `/{projectKey}/customer-groups/key={key}` | `ByProjectKey\CustomerGroups\KeyKey::head()` |
| Update CustomerGroup by Key | POST | `/{projectKey}/customer-groups/key={key}` | `ByProjectKey\CustomerGroups\KeyKey::post()` |
| Delete CustomerGroup by ID | DELETE | `/{projectKey}/customer-groups/{ID}` | `ByProjectKey\CustomerGroups::deleteByID()` |
| Get CustomerGroup by ID | GET | `/{projectKey}/customer-groups/{ID}` | `ByProjectKey\CustomerGroups::getByID()` |
| Check if CustomerGroup exists by ID | HEAD | `/{projectKey}/customer-groups/{ID}` | `ByProjectKey\CustomerGroups::headByID()` |
| Update CustomerGroup by ID | POST | `/{projectKey}/customer-groups/{ID}` | `ByProjectKey\CustomerGroups::postByID()` |
| Query Customers | GET | `/{projectKey}/customers` | `ByProjectKey\Customers::get()` |
| Check if Customer exists by Query Predicate | HEAD | `/{projectKey}/customers` | `ByProjectKey\Customers::head()` |
| Create (sign up) Customer | POST | `/{projectKey}/customers` | `ByProjectKey\Customers::post()` |
| Create email token for Customer | POST | `/{projectKey}/customers/email-token` | `ByProjectKey\Customers\EmailToken::post()` |
| Get Customer by email token | GET | `/{projectKey}/customers/email-token={emailToken}` | `ByProjectKey\Customers\EmailTokenEmailToken::get()` |
| Verify email of Customer | POST | `/{projectKey}/customers/email/confirm` | `ByProjectKey\Customers\Email\Confirm::post()` |
| Delete Customer by Key | DELETE | `/{projectKey}/customers/key={key}` | `ByProjectKey\Customers\KeyKey::delete()` |
| Get Customer by Key | GET | `/{projectKey}/customers/key={key}` | `ByProjectKey\Customers\KeyKey::get()` |
| Check if Customer exists by Key | HEAD | `/{projectKey}/customers/key={key}` | `ByProjectKey\Customers\KeyKey::head()` |
| Update Customer by Key | POST | `/{projectKey}/customers/key={key}` | `ByProjectKey\Customers\KeyKey::post()` |
| Change password of Customer | POST | `/{projectKey}/customers/password` | `ByProjectKey\Customers\Password::post()` |
| Create password reset token for Customer | POST | `/{projectKey}/customers/password-token` | `ByProjectKey\Customers\PasswordToken::post()` |
| Get Customer by password token | GET | `/{projectKey}/customers/password-token={passwordToken}` | `ByProjectKey\Customers\PasswordTokenPasswordToken::get()` |
| Reset password of Customer | POST | `/{projectKey}/customers/password/reset` | `ByProjectKey\Customers\Password\Reset::post()` |
| Check if Customer Search index exists | HEAD | `/{projectKey}/customers/search` | `ByProjectKey\Customers\Search::head()` |
| Search Customers | POST | `/{projectKey}/customers/search` | `ByProjectKey\Customers\Search::post()` |
| Get indexing status of Customer Search | GET | `/{projectKey}/customers/search/indexing-status` | `ByProjectKey\Customers\Search\IndexingStatus::get()` |
| Delete Customer by ID | DELETE | `/{projectKey}/customers/{ID}` | `ByProjectKey\Customers::deleteByID()` |
| Get Customer by ID | GET | `/{projectKey}/customers/{ID}` | `ByProjectKey\Customers::getByID()` |
| Check if Customer exists by ID | HEAD | `/{projectKey}/customers/{ID}` | `ByProjectKey\Customers::headByID()` |
| Update Customer by ID | POST | `/{projectKey}/customers/{ID}` | `ByProjectKey\Customers::postByID()` |
| Query DiscountCodes | GET | `/{projectKey}/discount-codes` | `ByProjectKey\DiscountCodes::get()` |
| Check if DiscountCode exists by Query Predicate | HEAD | `/{projectKey}/discount-codes` | `ByProjectKey\DiscountCodes::head()` |
| Create DiscountCode | POST | `/{projectKey}/discount-codes` | `ByProjectKey\DiscountCodes::post()` |
| Delete DiscountCode by Key | DELETE | `/{projectKey}/discount-codes/key={key}` | `ByProjectKey\DiscountCodes\KeyKey::delete()` |
| Get DiscountCode by Key | GET | `/{projectKey}/discount-codes/key={key}` | `ByProjectKey\DiscountCodes\KeyKey::get()` |
| Check if DiscountCode exists by Key | HEAD | `/{projectKey}/discount-codes/key={key}` | `ByProjectKey\DiscountCodes\KeyKey::head()` |
| Update DiscountCode by Key | POST | `/{projectKey}/discount-codes/key={key}` | `ByProjectKey\DiscountCodes\KeyKey::post()` |
| Delete DiscountCode by ID | DELETE | `/{projectKey}/discount-codes/{ID}` | `ByProjectKey\DiscountCodes::deleteByID()` |
| Get DiscountCode by ID | GET | `/{projectKey}/discount-codes/{ID}` | `ByProjectKey\DiscountCodes::getByID()` |
| Check if DiscountCode exists by ID | HEAD | `/{projectKey}/discount-codes/{ID}` | `ByProjectKey\DiscountCodes::headByID()` |
| Update DiscountCode by ID | POST | `/{projectKey}/discount-codes/{ID}` | `ByProjectKey\DiscountCodes::postByID()` |
| Query DiscountGroups | GET | `/{projectKey}/discount-groups` | `ByProjectKey\DiscountGroups::get()` |
| Check if DiscountGroup exists by Query Predicate | HEAD | `/{projectKey}/discount-groups` | `ByProjectKey\DiscountGroups::head()` |
| Create DiscountGroup | POST | `/{projectKey}/discount-groups` | `ByProjectKey\DiscountGroups::post()` |
| Delete DiscountGroup by Key | DELETE | `/{projectKey}/discount-groups/key={key}` | `ByProjectKey\DiscountGroups\KeyKey::delete()` |
| Get DiscountGroup by Key | GET | `/{projectKey}/discount-groups/key={key}` | `ByProjectKey\DiscountGroups\KeyKey::get()` |
| Check if DiscountGroup exists by Key | HEAD | `/{projectKey}/discount-groups/key={key}` | `ByProjectKey\DiscountGroups\KeyKey::head()` |
| Update DiscountGroup by Key | POST | `/{projectKey}/discount-groups/key={key}` | `ByProjectKey\DiscountGroups\KeyKey::post()` |
| Delete DiscountGroup by ID | DELETE | `/{projectKey}/discount-groups/{ID}` | `ByProjectKey\DiscountGroups::deleteByID()` |
| Get DiscountGroup by ID | GET | `/{projectKey}/discount-groups/{ID}` | `ByProjectKey\DiscountGroups::getByID()` |
| Check if DiscountGroup exists by ID | HEAD | `/{projectKey}/discount-groups/{ID}` | `ByProjectKey\DiscountGroups::headByID()` |
| Update DiscountGroup by ID | POST | `/{projectKey}/discount-groups/{ID}` | `ByProjectKey\DiscountGroups::postByID()` |
| Query Extensions | GET | `/{projectKey}/extensions` | `ByProjectKey\Extensions::get()` |
| Check if Extension exists by Query Predicate | HEAD | `/{projectKey}/extensions` | `ByProjectKey\Extensions::head()` |
| Create Extension | POST | `/{projectKey}/extensions` | `ByProjectKey\Extensions::post()` |
| Validate Extension | POST | `/{projectKey}/extensions/validate` | `ByProjectKey\Extensions\Validate::post()` |
| Delete Extension by Key | DELETE | `/{projectKey}/extensions/key={key}` | `ByProjectKey\Extensions\KeyKey::delete()` |
| Get Extension by Key | GET | `/{projectKey}/extensions/key={key}` | `ByProjectKey\Extensions\KeyKey::get()` |
| Check if Extension exists by Key | HEAD | `/{projectKey}/extensions/key={key}` | `ByProjectKey\Extensions\KeyKey::head()` |
| Update Extension by Key | POST | `/{projectKey}/extensions/key={key}` | `ByProjectKey\Extensions\KeyKey::post()` |
| Delete Extension by ID | DELETE | `/{projectKey}/extensions/{ID}` | `ByProjectKey\Extensions::deleteByID()` |
| Get Extension by ID | GET | `/{projectKey}/extensions/{ID}` | `ByProjectKey\Extensions::getByID()` |
| Check if Extension exists by ID | HEAD | `/{projectKey}/extensions/{ID}` | `ByProjectKey\Extensions::headByID()` |
| Update Extension by ID | POST | `/{projectKey}/extensions/{ID}` | `ByProjectKey\Extensions::postByID()` |
| GraphQL | POST | `/{projectKey}/graphql` | `ByProjectKey\Graphql::post()` |
| Create an Associate in a Business Unit | POST | `/{projectKey}/in-business-unit/key={businessUnitKey}/me/customers` | `ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me\Customers::post()` |
| Query BusinessUnits in Store | GET | `/{projectKey}/in-store/key={storeKey}/business-units` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits::get()` |
| Check if BusinessUnit exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/business-units` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits::head()` |
| Create BusinessUnit in Store | POST | `/{projectKey}/in-store/key={storeKey}/business-units` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits::post()` |
| Delete BusinessUnit in Store by Key | DELETE | `/{projectKey}/in-store/key={storeKey}/business-units/key={key}` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey::delete()` |
| Get BusinessUnit in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/business-units/key={key}` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey::get()` |
| Check if BusinessUnit exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/business-units/key={key}` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey::head()` |
| Update BusinessUnit in Store by Key | POST | `/{projectKey}/in-store/key={storeKey}/business-units/key={key}` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey::post()` |
| Get Associate in BusinessUnit in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/business-units/key={key}/associates/{associateId}` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey\Associates::getByAssociateId()` |
| Delete BusinessUnit in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/business-units/{ID}` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits::deleteByID()` |
| Get BusinessUnit in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/business-units/{ID}` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits::getByID()` |
| Check if BusinessUnit exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/business-units/{ID}` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits::headByID()` |
| Update BusinessUnit in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/business-units/{ID}` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits::postByID()` |
| Get Associate in BusinessUnit in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/business-units/{businessUnitId}/associates/{associateId}` | `ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByBusinessUnitId\Associates::getByAssociateId()` |
| Query CartDiscounts in Store | GET | `/{projectKey}/in-store/key={storeKey}/cart-discounts` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts::get()` |
| Check if CartDiscount exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/cart-discounts` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts::head()` |
| Create CartDiscount in Store | POST | `/{projectKey}/in-store/key={storeKey}/cart-discounts` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts::post()` |
| Delete CartDiscount in Store by Key | DELETE | `/{projectKey}/in-store/key={storeKey}/cart-discounts/key={key}` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey::delete()` |
| Get CartDiscount in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/cart-discounts/key={key}` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey::get()` |
| Check if CartDiscount exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/cart-discounts/key={key}` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey::head()` |
| Update CartDiscount in Store by Key | POST | `/{projectKey}/in-store/key={storeKey}/cart-discounts/key={key}` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey::post()` |
| Delete CartDiscount in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/cart-discounts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts::deleteByID()` |
| Get CartDiscount in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/cart-discounts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts::getByID()` |
| Check if CartDiscount exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/cart-discounts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts::headByID()` |
| Update CartDiscount in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/cart-discounts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\CartDiscounts::postByID()` |
| Query Carts in Store | GET | `/{projectKey}/in-store/key={storeKey}/carts` | `ByProjectKey\InStore\KeyStoreKey\Carts::get()` |
| Check if Cart exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/carts` | `ByProjectKey\InStore\KeyStoreKey\Carts::head()` |
| Create Cart in Store | POST | `/{projectKey}/in-store/key={storeKey}/carts` | `ByProjectKey\InStore\KeyStoreKey\Carts::post()` |
| Get Cart in Store by Customer ID | GET | `/{projectKey}/in-store/key={storeKey}/carts/customer-id={customerId}` | `ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId::get()` |
| Check if Cart exists in Store by Customer ID | HEAD | `/{projectKey}/in-store/key={storeKey}/carts/customer-id={customerId}` | `ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId::head()` |
| Merge Cart in Store | POST | `/{projectKey}/in-store/key={storeKey}/carts/customer-id={customerId}/merge` | `ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId\Merge::post()` |
| Delete Cart in Store by Key | DELETE | `/{projectKey}/in-store/key={storeKey}/carts/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey::delete()` |
| Get Cart in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/carts/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey::get()` |
| Check if Cart exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/carts/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey::head()` |
| Update Cart in Store by Key | POST | `/{projectKey}/in-store/key={storeKey}/carts/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey::post()` |
| Replicate Cart in Store | POST | `/{projectKey}/in-store/key={storeKey}/carts/replicate` | `ByProjectKey\InStore\KeyStoreKey\Carts\Replicate::post()` |
| Delete Cart in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/carts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Carts::deleteByID()` |
| Get Cart in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/carts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Carts::getByID()` |
| Check if Cart exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/carts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Carts::headByID()` |
| Update Cart in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/carts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Carts::postByID()` |
| Query Categories in Store | GET | `/{projectKey}/in-store/key={storeKey}/categories` | `ByProjectKey\InStore\KeyStoreKey\Categories::get()` |
| Check if Category exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/categories` | `ByProjectKey\InStore\KeyStoreKey\Categories::head()` |
| Create Category in Store | POST | `/{projectKey}/in-store/key={storeKey}/categories` | `ByProjectKey\InStore\KeyStoreKey\Categories::post()` |
| Delete Category in Store by Key | DELETE | `/{projectKey}/in-store/key={storeKey}/categories/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey::delete()` |
| Get Category in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/categories/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey::get()` |
| Check if Category exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/categories/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey::head()` |
| Update Category in Store by Key | POST | `/{projectKey}/in-store/key={storeKey}/categories/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey::post()` |
| Delete Category in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/categories/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Categories::deleteByID()` |
| Get Category in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/categories/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Categories::getByID()` |
| Check if Category exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/categories/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Categories::headByID()` |
| Update Category in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/categories/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Categories::postByID()` |
| Query Customers in Store | GET | `/{projectKey}/in-store/key={storeKey}/customers` | `ByProjectKey\InStore\KeyStoreKey\Customers::get()` |
| Check if Customers exist in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/customers` | `ByProjectKey\InStore\KeyStoreKey\Customers::head()` |
| Create (sign up) Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/customers` | `ByProjectKey\InStore\KeyStoreKey\Customers::post()` |
| Create email token for Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/customers/email-token` | `ByProjectKey\InStore\KeyStoreKey\Customers\EmailToken::post()` |
| Get Customer in Store by email token | GET | `/{projectKey}/in-store/key={storeKey}/customers/email-token={emailToken}` | `ByProjectKey\InStore\KeyStoreKey\Customers\EmailTokenEmailToken::get()` |
| Verify email of Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/customers/email/confirm` | `ByProjectKey\InStore\KeyStoreKey\Customers\Email\Confirm::post()` |
| Delete Customer in Store by Key | DELETE | `/{projectKey}/in-store/key={storeKey}/customers/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey::delete()` |
| Get Customer in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/customers/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey::get()` |
| Check if Customer exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/customers/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey::head()` |
| Update Customer in Store by Key | POST | `/{projectKey}/in-store/key={storeKey}/customers/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey::post()` |
| Change password of Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/customers/password` | `ByProjectKey\InStore\KeyStoreKey\Customers\Password::post()` |
| Create password reset token for Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/customers/password-token` | `ByProjectKey\InStore\KeyStoreKey\Customers\PasswordToken::post()` |
| Get Customer in Store by password token | GET | `/{projectKey}/in-store/key={storeKey}/customers/password-token={passwordToken}` | `ByProjectKey\InStore\KeyStoreKey\Customers\PasswordTokenPasswordToken::get()` |
| Reset password of Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/customers/password/reset` | `ByProjectKey\InStore\KeyStoreKey\Customers\Password\Reset::post()` |
| Delete Customer in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/customers/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Customers::deleteByID()` |
| Get Customer in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/customers/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Customers::getByID()` |
| Check if Customer exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/customers/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Customers::headByID()` |
| Update Customer in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/customers/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Customers::postByID()` |
| Query DiscountCodes in Store | GET | `/{projectKey}/in-store/key={storeKey}/discount-codes` | `ByProjectKey\InStore\KeyStoreKey\DiscountCodes::get()` |
| Check if DiscountCode exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/discount-codes` | `ByProjectKey\InStore\KeyStoreKey\DiscountCodes::head()` |
| Get DiscountCode in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/discount-codes/key={key}` | `ByProjectKey\InStore\KeyStoreKey\DiscountCodes\KeyKey::get()` |
| Check if DiscountCode exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/discount-codes/key={key}` | `ByProjectKey\InStore\KeyStoreKey\DiscountCodes\KeyKey::head()` |
| Get DiscountCode in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/discount-codes/{ID}` | `ByProjectKey\InStore\KeyStoreKey\DiscountCodes::getByID()` |
| Check if DiscountCode exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/discount-codes/{ID}` | `ByProjectKey\InStore\KeyStoreKey\DiscountCodes::headByID()` |
| Authenticate (sign in) Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/login` | `ByProjectKey\InStore\KeyStoreKey\Login::post()` |
| Delete My Customer in Store | DELETE | `/{projectKey}/in-store/key={storeKey}/me` | `ByProjectKey\InStore\KeyStoreKey\Me::delete()` |
| Get My Customer in Store | GET | `/{projectKey}/in-store/key={storeKey}/me` | `ByProjectKey\InStore\KeyStoreKey\Me::get()` |
| Update My Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/me` | `ByProjectKey\InStore\KeyStoreKey\Me::post()` |
| Get My active Cart in Store | GET | `/{projectKey}/in-store/key={storeKey}/me/active-cart` | `ByProjectKey\InStore\KeyStoreKey\Me\ActiveCart::get()` |
| Check if active Cart exists in Store | HEAD | `/{projectKey}/in-store/key={storeKey}/me/active-cart` | `ByProjectKey\InStore\KeyStoreKey\Me\ActiveCart::head()` |
| Query My Carts in Store | GET | `/{projectKey}/in-store/key={storeKey}/me/carts` | `ByProjectKey\InStore\KeyStoreKey\Me\Carts::get()` |
| Check if My Cart exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/me/carts` | `ByProjectKey\InStore\KeyStoreKey\Me\Carts::head()` |
| Create My Cart in Store | POST | `/{projectKey}/in-store/key={storeKey}/me/carts` | `ByProjectKey\InStore\KeyStoreKey\Me\Carts::post()` |
| Delete My Cart in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/me/carts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Me\Carts::deleteByID()` |
| Get My Cart in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/me/carts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Me\Carts::getByID()` |
| Check if My Cart exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/me/carts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Me\Carts::headByID()` |
| Update My Cart in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/me/carts/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Me\Carts::postByID()` |
| Verify email of My Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/me/email/confirm` | `ByProjectKey\InStore\KeyStoreKey\Me\Email\Confirm::post()` |
| Authenticate (sign in) My Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/me/login` | `ByProjectKey\InStore\KeyStoreKey\Me\Login::post()` |
| Query My Orders in Store | GET | `/{projectKey}/in-store/key={storeKey}/me/orders` | `ByProjectKey\InStore\KeyStoreKey\Me\Orders::get()` |
| Check if My Order exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/me/orders` | `ByProjectKey\InStore\KeyStoreKey\Me\Orders::head()` |
| Create My Order in Store from Cart | POST | `/{projectKey}/in-store/key={storeKey}/me/orders` | `ByProjectKey\InStore\KeyStoreKey\Me\Orders::post()` |
| Get My Order in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/me/orders/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Me\Orders::getByID()` |
| Check if My Order exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/me/orders/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Me\Orders::headByID()` |
| Change password of My Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/me/password` | `ByProjectKey\InStore\KeyStoreKey\Me\Password::post()` |
| Reset password of My Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/me/password/reset` | `ByProjectKey\InStore\KeyStoreKey\Me\Password\Reset::post()` |
| Query My ShoppingLists in Store | GET | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::get()` |
| Check if My ShoppingList exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::head()` |
| Create My ShoppingList in Store | POST | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::post()` |
| Delete My ShoppingList in Store by Key | DELETE | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey::delete()` |
| Get My ShoppingList in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey::get()` |
| Check if My ShoppingList exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey::head()` |
| Update My ShoppingList in Store by Key | POST | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey::post()` |
| Delete My ShoppingList in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::deleteByID()` |
| Get My ShoppingList in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::getByID()` |
| Check if My ShoppingList exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::headByID()` |
| Update My ShoppingList in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::postByID()` |
| Create (sign up) My Customer in Store | POST | `/{projectKey}/in-store/key={storeKey}/me/signup` | `ByProjectKey\InStore\KeyStoreKey\Me\Signup::post()` |
| Query Orders in Store | GET | `/{projectKey}/in-store/key={storeKey}/orders` | `ByProjectKey\InStore\KeyStoreKey\Orders::get()` |
| Check if Order exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/orders` | `ByProjectKey\InStore\KeyStoreKey\Orders::head()` |
| Create Order in Store | POST | `/{projectKey}/in-store/key={storeKey}/orders` | `ByProjectKey\InStore\KeyStoreKey\Orders::post()` |
| Delete Order in Store by OrderNumber | DELETE | `/{projectKey}/in-store/key={storeKey}/orders/order-number={orderNumber}` | `ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber::delete()` |
| Get Order in Store by OrderNumber | GET | `/{projectKey}/in-store/key={storeKey}/orders/order-number={orderNumber}` | `ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber::get()` |
| Check if Order exists in Store by OrderNumber | HEAD | `/{projectKey}/in-store/key={storeKey}/orders/order-number={orderNumber}` | `ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber::head()` |
| Update Order in Store by OrderNumber | POST | `/{projectKey}/in-store/key={storeKey}/orders/order-number={orderNumber}` | `ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber::post()` |
| Create Order in Store from Quote | POST | `/{projectKey}/in-store/key={storeKey}/orders/quotes` | `ByProjectKey\InStore\KeyStoreKey\Orders\Quotes::post()` |
| Delete Order in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/orders/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Orders::deleteByID()` |
| Get Order in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/orders/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Orders::getByID()` |
| Check if Order exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/orders/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Orders::headByID()` |
| Update Order in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/orders/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Orders::postByID()` |
| Get ProductProjection in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/product-projections/key={key}` | `ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey::get()` |
| Check if ProductProjection exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/product-projections/key={key}` | `ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey::head()` |
| Get Variant Attributes in Store | GET | `/{projectKey}/in-store/key={storeKey}/product-projections/key={key}/variant-attributes` | `ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey\VariantAttributes::get()` |
| Get ProductProjection in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/product-projections/{ID}` | `ByProjectKey\InStore\KeyStoreKey\ProductProjections::getByID()` |
| Check if ProductProjection exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/product-projections/{ID}` | `ByProjectKey\InStore\KeyStoreKey\ProductProjections::headByID()` |
| Get Variant Attributes in Store | GET | `/{projectKey}/in-store/key={storeKey}/product-projections/{ID}/variant-attributes` | `ByProjectKey\InStore\KeyStoreKey\ProductProjections\ByID\VariantAttributes::get()` |
| Query Products assigned to active ProductSelections in Store | GET | `/{projectKey}/in-store/key={storeKey}/product-selection-assignments` | `ByProjectKey\InStore\KeyStoreKey\ProductSelectionAssignments::get()` |
| Query ProductTailoring in Store | GET | `/{projectKey}/in-store/key={storeKey}/product-tailoring` | `ByProjectKey\InStore\KeyStoreKey\ProductTailoring::get()` |
| Create ProductTailoring in Store | POST | `/{projectKey}/in-store/key={storeKey}/product-tailoring` | `ByProjectKey\InStore\KeyStoreKey\ProductTailoring::post()` |
| Delete ProductTailoring assigned to Product in Store by Product Key | DELETE | `/{projectKey}/in-store/key={storeKey}/products/key={productKey}/product-tailoring` | `ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring::delete()` |
| Get ProductTailoring assigned to Product in Store by Product Key | GET | `/{projectKey}/in-store/key={storeKey}/products/key={productKey}/product-tailoring` | `ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring::get()` |
| Update ProductTailoring assigned to Product in Store by Product Key | POST | `/{projectKey}/in-store/key={storeKey}/products/key={productKey}/product-tailoring` | `ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring::post()` |
| Delete ProductTailoring assigned to Product in Store | DELETE | `/{projectKey}/in-store/key={storeKey}/products/{productID}/product-tailoring` | `ByProjectKey\InStore\KeyStoreKey\Products\ByProductID\ProductTailoring::delete()` |
| Get ProductTailoring assigned to Product in Store by Product ID | GET | `/{projectKey}/in-store/key={storeKey}/products/{productID}/product-tailoring` | `ByProjectKey\InStore\KeyStoreKey\Products\ByProductID\ProductTailoring::get()` |
| Update ProductTailoring assigned to Product in Store by Product ID | POST | `/{projectKey}/in-store/key={storeKey}/products/{productID}/product-tailoring` | `ByProjectKey\InStore\KeyStoreKey\Products\ByProductID\ProductTailoring::post()` |
| Query QuoteRequests in Store | GET | `/{projectKey}/in-store/key={storeKey}/quote-requests` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests::get()` |
| Check if QuoteRequest exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/quote-requests` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests::head()` |
| Create QuoteRequest in Store | POST | `/{projectKey}/in-store/key={storeKey}/quote-requests` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests::post()` |
| Delete QuoteRequest in Store by Key | DELETE | `/{projectKey}/in-store/key={storeKey}/quote-requests/key={key}` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests\KeyKey::delete()` |
| Get QuoteRequest in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/quote-requests/key={key}` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests\KeyKey::get()` |
| Check if QuoteRequest exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/quote-requests/key={key}` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests\KeyKey::head()` |
| Update QuoteRequest in Store by Key | POST | `/{projectKey}/in-store/key={storeKey}/quote-requests/key={key}` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests\KeyKey::post()` |
| Delete QuoteRequest in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/quote-requests/{ID}` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests::deleteByID()` |
| Get QuoteRequest in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/quote-requests/{ID}` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests::getByID()` |
| Check if QuoteRequest exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/quote-requests/{ID}` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests::headByID()` |
| Update QuoteRequest in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/quote-requests/{ID}` | `ByProjectKey\InStore\KeyStoreKey\QuoteRequests::postByID()` |
| Query Quotes in Store | GET | `/{projectKey}/in-store/key={storeKey}/quotes` | `ByProjectKey\InStore\KeyStoreKey\Quotes::get()` |
| Check if Quote exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/quotes` | `ByProjectKey\InStore\KeyStoreKey\Quotes::head()` |
| Create Quote in Store | POST | `/{projectKey}/in-store/key={storeKey}/quotes` | `ByProjectKey\InStore\KeyStoreKey\Quotes::post()` |
| Delete Quote in Store by Key | DELETE | `/{projectKey}/in-store/key={storeKey}/quotes/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey::delete()` |
| Get Quote in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/quotes/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey::get()` |
| Check if Quote exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/quotes/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey::head()` |
| Update Quote in Store by Key | POST | `/{projectKey}/in-store/key={storeKey}/quotes/key={key}` | `ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey::post()` |
| Delete Quote in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/quotes/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Quotes::deleteByID()` |
| Get Quote in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/quotes/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Quotes::getByID()` |
| Check if Quote exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/quotes/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Quotes::headByID()` |
| Update Quote in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/quotes/{ID}` | `ByProjectKey\InStore\KeyStoreKey\Quotes::postByID()` |
| Get matching ShippingMethods for a Cart in a Store | GET | `/{projectKey}/in-store/key={storeKey}/shipping-methods/matching-cart` | `ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart::get()` |
| Check if matching ShippingMethod exists for a Cart in Store | HEAD | `/{projectKey}/in-store/key={storeKey}/shipping-methods/matching-cart` | `ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart::head()` |
| Query ShoppingLists in Store | GET | `/{projectKey}/in-store/key={storeKey}/shopping-lists` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists::get()` |
| Check if ShoppingList exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/shopping-lists` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists::head()` |
| Create ShoppingList in Store | POST | `/{projectKey}/in-store/key={storeKey}/shopping-lists` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists::post()` |
| Delete ShoppingList in Store by Key | DELETE | `/{projectKey}/in-store/key={storeKey}/shopping-lists/key={key}` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey::delete()` |
| Get ShoppingList in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/shopping-lists/key={key}` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey::get()` |
| Check if ShoppingList exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/shopping-lists/key={key}` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey::head()` |
| Update ShoppingList in Store by Key | POST | `/{projectKey}/in-store/key={storeKey}/shopping-lists/key={key}` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey::post()` |
| Delete ShoppingList in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/shopping-lists/{ID}` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists::deleteByID()` |
| Get ShoppingList in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/shopping-lists/{ID}` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists::getByID()` |
| Check if ShoppingList exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/shopping-lists/{ID}` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists::headByID()` |
| Update ShoppingList in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/shopping-lists/{ID}` | `ByProjectKey\InStore\KeyStoreKey\ShoppingLists::postByID()` |
| Query StagedQuotes in Store | GET | `/{projectKey}/in-store/key={storeKey}/staged-quotes` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes::get()` |
| Check if StagedQuote exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/staged-quotes` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes::head()` |
| Create StagedQuote in Store | POST | `/{projectKey}/in-store/key={storeKey}/staged-quotes` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes::post()` |
| Delete StagedQuote in Store by Key | DELETE | `/{projectKey}/in-store/key={storeKey}/staged-quotes/key={key}` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey::delete()` |
| Get StagedQuote in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/staged-quotes/key={key}` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey::get()` |
| Check if StagedQuote exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/staged-quotes/key={key}` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey::head()` |
| Update StagedQuote in Store by Key | POST | `/{projectKey}/in-store/key={storeKey}/staged-quotes/key={key}` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey::post()` |
| Delete StagedQuote in Store by ID | DELETE | `/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes::deleteByID()` |
| Get StagedQuote in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes::getByID()` |
| Check if StagedQuote exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes::headByID()` |
| Update StagedQuote in Store by ID | POST | `/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}` | `ByProjectKey\InStore\KeyStoreKey\StagedQuotes::postByID()` |
| Query VariantProjections in Store | GET | `/{projectKey}/in-store/key={storeKey}/variant-projections` | `ByProjectKey\InStore\KeyStoreKey\VariantProjections::get()` |
| Check if VariantProjection exists in Store by Query Predicate | HEAD | `/{projectKey}/in-store/key={storeKey}/variant-projections` | `ByProjectKey\InStore\KeyStoreKey\VariantProjections::head()` |
| Get VariantProjection in Store by Key | GET | `/{projectKey}/in-store/key={storeKey}/variant-projections/key={key}` | `ByProjectKey\InStore\KeyStoreKey\VariantProjections\KeyKey::get()` |
| Check if VariantProjection exists in Store by Key | HEAD | `/{projectKey}/in-store/key={storeKey}/variant-projections/key={key}` | `ByProjectKey\InStore\KeyStoreKey\VariantProjections\KeyKey::head()` |
| Get VariantProjection in Store by ID | GET | `/{projectKey}/in-store/key={storeKey}/variant-projections/{ID}` | `ByProjectKey\InStore\KeyStoreKey\VariantProjections::getByID()` |
| Check if VariantProjection exists in Store by ID | HEAD | `/{projectKey}/in-store/key={storeKey}/variant-projections/{ID}` | `ByProjectKey\InStore\KeyStoreKey\VariantProjections::headByID()` |
| Query InventoryEntries | GET | `/{projectKey}/inventory` | `ByProjectKey\Inventory::get()` |
| Check if InventoryEntry exists by Query Predicate | HEAD | `/{projectKey}/inventory` | `ByProjectKey\Inventory::head()` |
| Create InventoryEntry | POST | `/{projectKey}/inventory` | `ByProjectKey\Inventory::post()` |
| Delete InventoryEntry by Key | DELETE | `/{projectKey}/inventory/key={key}` | `ByProjectKey\Inventory\KeyKey::delete()` |
| Get InventoryEntry by Key | GET | `/{projectKey}/inventory/key={key}` | `ByProjectKey\Inventory\KeyKey::get()` |
| Check if InventoryEntry exists by Key | HEAD | `/{projectKey}/inventory/key={key}` | `ByProjectKey\Inventory\KeyKey::head()` |
| Update InventoryEntry by Key | POST | `/{projectKey}/inventory/key={key}` | `ByProjectKey\Inventory\KeyKey::post()` |
| Delete InventoryEntry by ID | DELETE | `/{projectKey}/inventory/{ID}` | `ByProjectKey\Inventory::deleteByID()` |
| Get InventoryEntry by ID | GET | `/{projectKey}/inventory/{ID}` | `ByProjectKey\Inventory::getByID()` |
| Check if InventoryEntry exists by ID | HEAD | `/{projectKey}/inventory/{ID}` | `ByProjectKey\Inventory::headByID()` |
| Update InventoryEntry by ID | POST | `/{projectKey}/inventory/{ID}` | `ByProjectKey\Inventory::postByID()` |
| Authenticate (sign in) Customer | POST | `/{projectKey}/login` | `ByProjectKey\Login::post()` |
| Query MCP Servers | GET | `/{projectKey}/mcp-servers` | `ByProjectKey\McpServers::get()` |
| Create MCP Server | POST | `/{projectKey}/mcp-servers` | `ByProjectKey\McpServers::post()` |
| Delete MCP Server by Key | DELETE | `/{projectKey}/mcp-servers/key={key}` | `ByProjectKey\McpServers\KeyKey::delete()` |
| Get MCP Server by Key | GET | `/{projectKey}/mcp-servers/key={key}` | `ByProjectKey\McpServers\KeyKey::get()` |
| Update MCP Server by Key | POST | `/{projectKey}/mcp-servers/key={key}` | `ByProjectKey\McpServers\KeyKey::post()` |
| Query MCP Server types | GET | `/{projectKey}/mcp-servers/types` | `ByProjectKey\McpServers\Types::get()` |
| Get MCP Server type | GET | `/{projectKey}/mcp-servers/types/{mcpServerType}` | `ByProjectKey\McpServers\Types::getByMcpServerType()` |
| Delete MCP Server by ID | DELETE | `/{projectKey}/mcp-servers/{ID}` | `ByProjectKey\McpServers::deleteByID()` |
| Get MCP Server by ID | GET | `/{projectKey}/mcp-servers/{ID}` | `ByProjectKey\McpServers::getByID()` |
| Update MCP Server by ID | POST | `/{projectKey}/mcp-servers/{ID}` | `ByProjectKey\McpServers::postByID()` |
| Delete My Customer | DELETE | `/{projectKey}/me` | `ByProjectKey\Me::delete()` |
| Get My Customer | GET | `/{projectKey}/me` | `ByProjectKey\Me::get()` |
| Update My Customer | POST | `/{projectKey}/me` | `ByProjectKey\Me::post()` |
| Get My active Cart | GET | `/{projectKey}/me/active-cart` | `ByProjectKey\Me\ActiveCart::get()` |
| Check if My active Cart exists by Query Predicate | HEAD | `/{projectKey}/me/active-cart` | `ByProjectKey\Me\ActiveCart::head()` |
| Query My Business Units | GET | `/{projectKey}/me/business-units` | `ByProjectKey\Me\BusinessUnits::get()` |
| Check if My Business Unit exists by Query Predicate | HEAD | `/{projectKey}/me/business-units` | `ByProjectKey\Me\BusinessUnits::head()` |
| Create My Business Units | POST | `/{projectKey}/me/business-units` | `ByProjectKey\Me\BusinessUnits::post()` |
| Get My Business Unit by Key | GET | `/{projectKey}/me/business-units/key={key}` | `ByProjectKey\Me\BusinessUnits\KeyKey::get()` |
| Check if My Business Unit exists by Key | HEAD | `/{projectKey}/me/business-units/key={key}` | `ByProjectKey\Me\BusinessUnits\KeyKey::head()` |
| Update My Business Unit by Key | POST | `/{projectKey}/me/business-units/key={key}` | `ByProjectKey\Me\BusinessUnits\KeyKey::post()` |
| Get My Business Unit by ID | GET | `/{projectKey}/me/business-units/{ID}` | `ByProjectKey\Me\BusinessUnits::getByID()` |
| Check if My Business Unit exists by ID | HEAD | `/{projectKey}/me/business-units/{ID}` | `ByProjectKey\Me\BusinessUnits::headByID()` |
| Update My Business Units by ID | POST | `/{projectKey}/me/business-units/{ID}` | `ByProjectKey\Me\BusinessUnits::postByID()` |
| Query My Carts | GET | `/{projectKey}/me/carts` | `ByProjectKey\Me\Carts::get()` |
| Check if My Cart exists by Query Predicate | HEAD | `/{projectKey}/me/carts` | `ByProjectKey\Me\Carts::head()` |
| Create My Cart | POST | `/{projectKey}/me/carts` | `ByProjectKey\Me\Carts::post()` |
| Replicate My Cart | POST | `/{projectKey}/me/carts/replicate` | `ByProjectKey\Me\Carts\Replicate::post()` |
| Delete My Cart by ID | DELETE | `/{projectKey}/me/carts/{ID}` | `ByProjectKey\Me\Carts::deleteByID()` |
| Get My Cart by ID | GET | `/{projectKey}/me/carts/{ID}` | `ByProjectKey\Me\Carts::getByID()` |
| Check if My Cart exists by ID | HEAD | `/{projectKey}/me/carts/{ID}` | `ByProjectKey\Me\Carts::headByID()` |
| Update My Cart by ID | POST | `/{projectKey}/me/carts/{ID}` | `ByProjectKey\Me\Carts::postByID()` |
| Verify email of My Customer | POST | `/{projectKey}/me/email/confirm` | `ByProjectKey\Me\Email\Confirm::post()` |
| Authenticate (sign in) My Customer | POST | `/{projectKey}/me/login` | `ByProjectKey\Me\Login::post()` |
| Query My Orders | GET | `/{projectKey}/me/orders` | `ByProjectKey\Me\Orders::get()` |
| Check if My Order exists by Query Predicate | HEAD | `/{projectKey}/me/orders` | `ByProjectKey\Me\Orders::head()` |
| Create My Order | POST | `/{projectKey}/me/orders` | `ByProjectKey\Me\Orders::post()` |
| Create My Order from Quote | POST | `/{projectKey}/me/orders/quotes` | `ByProjectKey\Me\Orders\Quotes::post()` |
| Get My Order by ID | GET | `/{projectKey}/me/orders/{ID}` | `ByProjectKey\Me\Orders::getByID()` |
| Check if My Order exists by ID | HEAD | `/{projectKey}/me/orders/{ID}` | `ByProjectKey\Me\Orders::headByID()` |
| Change password of My Customer | POST | `/{projectKey}/me/password` | `ByProjectKey\Me\Password::post()` |
| Reset password of My Customer | POST | `/{projectKey}/me/password/reset` | `ByProjectKey\Me\Password\Reset::post()` |
| Query My Payments | GET | `/{projectKey}/me/payments` | `ByProjectKey\Me\Payments::get()` |
| Check if My Payment exists by Query Predicate | HEAD | `/{projectKey}/me/payments` | `ByProjectKey\Me\Payments::head()` |
| Create My Payment | POST | `/{projectKey}/me/payments` | `ByProjectKey\Me\Payments::post()` |
| Delete My Payment by ID | DELETE | `/{projectKey}/me/payments/{ID}` | `ByProjectKey\Me\Payments::deleteByID()` |
| Get My Payment by ID | GET | `/{projectKey}/me/payments/{ID}` | `ByProjectKey\Me\Payments::getByID()` |
| Check if My Payment exists by ID | HEAD | `/{projectKey}/me/payments/{ID}` | `ByProjectKey\Me\Payments::headByID()` |
| Update My Payment by ID | POST | `/{projectKey}/me/payments/{ID}` | `ByProjectKey\Me\Payments::postByID()` |
| Query My QuoteRequests | GET | `/{projectKey}/me/quote-requests` | `ByProjectKey\Me\QuoteRequests::get()` |
| Check if My QuoteRequest exists by Query Predicate | HEAD | `/{projectKey}/me/quote-requests` | `ByProjectKey\Me\QuoteRequests::head()` |
| Create My QuoteRequest | POST | `/{projectKey}/me/quote-requests` | `ByProjectKey\Me\QuoteRequests::post()` |
| Get My QuoteRequest by Key | GET | `/{projectKey}/me/quote-requests/key={key}` | `ByProjectKey\Me\QuoteRequests\KeyKey::get()` |
| Check if My QuoteRequest exists by Key | HEAD | `/{projectKey}/me/quote-requests/key={key}` | `ByProjectKey\Me\QuoteRequests\KeyKey::head()` |
| Update My QuoteRequest by Key | POST | `/{projectKey}/me/quote-requests/key={key}` | `ByProjectKey\Me\QuoteRequests\KeyKey::post()` |
| Get My QuoteRequest by ID | GET | `/{projectKey}/me/quote-requests/{ID}` | `ByProjectKey\Me\QuoteRequests::getByID()` |
| Check if My QuoteRequest exists by ID | HEAD | `/{projectKey}/me/quote-requests/{ID}` | `ByProjectKey\Me\QuoteRequests::headByID()` |
| Update My QuoteRequest by ID | POST | `/{projectKey}/me/quote-requests/{ID}` | `ByProjectKey\Me\QuoteRequests::postByID()` |
| Query My Quotes | GET | `/{projectKey}/me/quotes` | `ByProjectKey\Me\Quotes::get()` |
| Check if My Quote exists by Query Predicate | HEAD | `/{projectKey}/me/quotes` | `ByProjectKey\Me\Quotes::head()` |
| Get My Quote by Key | GET | `/{projectKey}/me/quotes/key={key}` | `ByProjectKey\Me\Quotes\KeyKey::get()` |
| Check if My Quote exists by Key | HEAD | `/{projectKey}/me/quotes/key={key}` | `ByProjectKey\Me\Quotes\KeyKey::head()` |
| Update My Quote by Key | POST | `/{projectKey}/me/quotes/key={key}` | `ByProjectKey\Me\Quotes\KeyKey::post()` |
| Get My Quote by ID | GET | `/{projectKey}/me/quotes/{ID}` | `ByProjectKey\Me\Quotes::getByID()` |
| Check if My Quote exists by ID | HEAD | `/{projectKey}/me/quotes/{ID}` | `ByProjectKey\Me\Quotes::headByID()` |
| Update My Quote by ID | POST | `/{projectKey}/me/quotes/{ID}` | `ByProjectKey\Me\Quotes::postByID()` |
| Query My ShoppingLists | GET | `/{projectKey}/me/shopping-lists` | `ByProjectKey\Me\ShoppingLists::get()` |
| Check if My ShoppingList exists by Query Predicate | HEAD | `/{projectKey}/me/shopping-lists` | `ByProjectKey\Me\ShoppingLists::head()` |
| Create My ShoppingList | POST | `/{projectKey}/me/shopping-lists` | `ByProjectKey\Me\ShoppingLists::post()` |
| Delete My ShoppingList by Key | DELETE | `/{projectKey}/me/shopping-lists/key={key}` | `ByProjectKey\Me\ShoppingLists\KeyKey::delete()` |
| Get My ShoppingList by Key | GET | `/{projectKey}/me/shopping-lists/key={key}` | `ByProjectKey\Me\ShoppingLists\KeyKey::get()` |
| Check if My ShoppingList exists by Key | HEAD | `/{projectKey}/me/shopping-lists/key={key}` | `ByProjectKey\Me\ShoppingLists\KeyKey::head()` |
| Update My ShoppingList by Key | POST | `/{projectKey}/me/shopping-lists/key={key}` | `ByProjectKey\Me\ShoppingLists\KeyKey::post()` |
| Delete My ShoppingList by ID | DELETE | `/{projectKey}/me/shopping-lists/{ID}` | `ByProjectKey\Me\ShoppingLists::deleteByID()` |
| Get My ShoppingList by ID | GET | `/{projectKey}/me/shopping-lists/{ID}` | `ByProjectKey\Me\ShoppingLists::getByID()` |
| Check if My ShoppingList exists by ID | HEAD | `/{projectKey}/me/shopping-lists/{ID}` | `ByProjectKey\Me\ShoppingLists::headByID()` |
| Update My ShoppingList by ID | POST | `/{projectKey}/me/shopping-lists/{ID}` | `ByProjectKey\Me\ShoppingLists::postByID()` |
| Create (sign up) My Customer | POST | `/{projectKey}/me/signup` | `ByProjectKey\Me\Signup::post()` |
| Query Messages | GET | `/{projectKey}/messages` | `ByProjectKey\Messages::get()` |
| Check if Message exists by Query Predicate | HEAD | `/{projectKey}/messages` | `ByProjectKey\Messages::head()` |
| Get Message by ID | GET | `/{projectKey}/messages/{ID}` | `ByProjectKey\Messages::getByID()` |
| Check if Message exists by ID | HEAD | `/{projectKey}/messages/{ID}` | `ByProjectKey\Messages::headByID()` |
| Query Orders | GET | `/{projectKey}/orders` | `ByProjectKey\Orders::get()` |
| Check if Order exists by Query Predicate | HEAD | `/{projectKey}/orders` | `ByProjectKey\Orders::head()` |
| Create Order | POST | `/{projectKey}/orders` | `ByProjectKey\Orders::post()` |
| Query OrderEdits | GET | `/{projectKey}/orders/edits` | `ByProjectKey\Orders\Edits::get()` |
| Check if OrderEdit exists by Query Predicate | HEAD | `/{projectKey}/orders/edits` | `ByProjectKey\Orders\Edits::head()` |
| Create OrderEdit | POST | `/{projectKey}/orders/edits` | `ByProjectKey\Orders\Edits::post()` |
| Delete OrderEdit by Key | DELETE | `/{projectKey}/orders/edits/key={key}` | `ByProjectKey\Orders\Edits\KeyKey::delete()` |
| Get OrderEdit by Key | GET | `/{projectKey}/orders/edits/key={key}` | `ByProjectKey\Orders\Edits\KeyKey::get()` |
| Check if OrderEdit exists by Key | HEAD | `/{projectKey}/orders/edits/key={key}` | `ByProjectKey\Orders\Edits\KeyKey::head()` |
| Update OrderEdit by Key | POST | `/{projectKey}/orders/edits/key={key}` | `ByProjectKey\Orders\Edits\KeyKey::post()` |
| Delete OrderEdit by ID | DELETE | `/{projectKey}/orders/edits/{ID}` | `ByProjectKey\Orders\Edits::deleteByID()` |
| Get OrderEdit by ID | GET | `/{projectKey}/orders/edits/{ID}` | `ByProjectKey\Orders\Edits::getByID()` |
| Check if OrderEdit exists by ID | HEAD | `/{projectKey}/orders/edits/{ID}` | `ByProjectKey\Orders\Edits::headByID()` |
| Update OrderEdit by ID | POST | `/{projectKey}/orders/edits/{ID}` | `ByProjectKey\Orders\Edits::postByID()` |
| Apply order edit | POST | `/{projectKey}/orders/edits/{ID}/apply` | `ByProjectKey\Orders\Edits\ByID\Apply::post()` |
| Create Order by Import | POST | `/{projectKey}/orders/import` | `ByProjectKey\Orders\Import::post()` |
| Delete Order by OrderNumber | DELETE | `/{projectKey}/orders/order-number={orderNumber}` | `ByProjectKey\Orders\OrderNumberOrderNumber::delete()` |
| Get Order by OrderNumber | GET | `/{projectKey}/orders/order-number={orderNumber}` | `ByProjectKey\Orders\OrderNumberOrderNumber::get()` |
| Check if Order exists by OrderNumber | HEAD | `/{projectKey}/orders/order-number={orderNumber}` | `ByProjectKey\Orders\OrderNumberOrderNumber::head()` |
| Update Order by OrderNumber | POST | `/{projectKey}/orders/order-number={orderNumber}` | `ByProjectKey\Orders\OrderNumberOrderNumber::post()` |
| Create Order from Quote | POST | `/{projectKey}/orders/quotes` | `ByProjectKey\Orders\Quotes::post()` |
| Checks whether a search index for the Project's Orders exists. | HEAD | `/{projectKey}/orders/search` | `ByProjectKey\Orders\Search::head()` |
| Search Orders | POST | `/{projectKey}/orders/search` | `ByProjectKey\Orders\Search::post()` |
| Delete Order by ID | DELETE | `/{projectKey}/orders/{ID}` | `ByProjectKey\Orders::deleteByID()` |
| Get Order by ID | GET | `/{projectKey}/orders/{ID}` | `ByProjectKey\Orders::getByID()` |
| Check if Order exists by ID | HEAD | `/{projectKey}/orders/{ID}` | `ByProjectKey\Orders::headByID()` |
| Update Order by ID | POST | `/{projectKey}/orders/{ID}` | `ByProjectKey\Orders::postByID()` |
| Query PaymentMethods | GET | `/{projectKey}/payment-methods` | `ByProjectKey\PaymentMethods::get()` |
| Check if PaymentMethod exists by Query Predicate | HEAD | `/{projectKey}/payment-methods` | `ByProjectKey\PaymentMethods::head()` |
| Create PaymentMethod | POST | `/{projectKey}/payment-methods` | `ByProjectKey\PaymentMethods::post()` |
| Delete PaymentMethod by Key | DELETE | `/{projectKey}/payment-methods/key={key}` | `ByProjectKey\PaymentMethods\KeyKey::delete()` |
| Get PaymentMethod by Key | GET | `/{projectKey}/payment-methods/key={key}` | `ByProjectKey\PaymentMethods\KeyKey::get()` |
| Check if PaymentMethod exists by Key | HEAD | `/{projectKey}/payment-methods/key={key}` | `ByProjectKey\PaymentMethods\KeyKey::head()` |
| Update PaymentMethod by Key | POST | `/{projectKey}/payment-methods/key={key}` | `ByProjectKey\PaymentMethods\KeyKey::post()` |
| Delete PaymentMethod by ID | DELETE | `/{projectKey}/payment-methods/{ID}` | `ByProjectKey\PaymentMethods::deleteByID()` |
| Get PaymentMethod by ID | GET | `/{projectKey}/payment-methods/{ID}` | `ByProjectKey\PaymentMethods::getByID()` |
| Check if PaymentMethod exists by ID | HEAD | `/{projectKey}/payment-methods/{ID}` | `ByProjectKey\PaymentMethods::headByID()` |
| Update PaymentMethod by ID | POST | `/{projectKey}/payment-methods/{ID}` | `ByProjectKey\PaymentMethods::postByID()` |
| Query Payments | GET | `/{projectKey}/payments` | `ByProjectKey\Payments::get()` |
| Check if Payment exists by Query Predicate | HEAD | `/{projectKey}/payments` | `ByProjectKey\Payments::head()` |
| Create Payment | POST | `/{projectKey}/payments` | `ByProjectKey\Payments::post()` |
| Delete Payment by Key | DELETE | `/{projectKey}/payments/key={key}` | `ByProjectKey\Payments\KeyKey::delete()` |
| Get Payment by Key | GET | `/{projectKey}/payments/key={key}` | `ByProjectKey\Payments\KeyKey::get()` |
| Check if Payment exists by Key | HEAD | `/{projectKey}/payments/key={key}` | `ByProjectKey\Payments\KeyKey::head()` |
| Update Payment by Key | POST | `/{projectKey}/payments/key={key}` | `ByProjectKey\Payments\KeyKey::post()` |
| Delete Payment by ID | DELETE | `/{projectKey}/payments/{ID}` | `ByProjectKey\Payments::deleteByID()` |
| Get Payment by ID | GET | `/{projectKey}/payments/{ID}` | `ByProjectKey\Payments::getByID()` |
| Check if Payment exists by ID | HEAD | `/{projectKey}/payments/{ID}` | `ByProjectKey\Payments::headByID()` |
| Update Payment by ID | POST | `/{projectKey}/payments/{ID}` | `ByProjectKey\Payments::postByID()` |
| Query ProductDiscounts | GET | `/{projectKey}/product-discounts` | `ByProjectKey\ProductDiscounts::get()` |
| Check if ProductDiscount exists by Query Predicate | HEAD | `/{projectKey}/product-discounts` | `ByProjectKey\ProductDiscounts::head()` |
| Create ProductDiscount | POST | `/{projectKey}/product-discounts` | `ByProjectKey\ProductDiscounts::post()` |
| Delete ProductDiscount by Key | DELETE | `/{projectKey}/product-discounts/key={key}` | `ByProjectKey\ProductDiscounts\KeyKey::delete()` |
| Get ProductDiscount by Key | GET | `/{projectKey}/product-discounts/key={key}` | `ByProjectKey\ProductDiscounts\KeyKey::get()` |
| Check if ProductDiscount exists by Key | HEAD | `/{projectKey}/product-discounts/key={key}` | `ByProjectKey\ProductDiscounts\KeyKey::head()` |
| Update ProductDiscount by Key | POST | `/{projectKey}/product-discounts/key={key}` | `ByProjectKey\ProductDiscounts\KeyKey::post()` |
| Get Matching ProductDiscount | POST | `/{projectKey}/product-discounts/matching` | `ByProjectKey\ProductDiscounts\Matching::post()` |
| Delete ProductDiscount by ID | DELETE | `/{projectKey}/product-discounts/{ID}` | `ByProjectKey\ProductDiscounts::deleteByID()` |
| Get ProductDiscount by ID | GET | `/{projectKey}/product-discounts/{ID}` | `ByProjectKey\ProductDiscounts::getByID()` |
| Check if ProductDiscount exists by ID | HEAD | `/{projectKey}/product-discounts/{ID}` | `ByProjectKey\ProductDiscounts::headByID()` |
| Update ProductDiscount by ID | POST | `/{projectKey}/product-discounts/{ID}` | `ByProjectKey\ProductDiscounts::postByID()` |
| Query ProductProjections | GET | `/{projectKey}/product-projections` | `ByProjectKey\ProductProjections::get()` |
| Check if ProductProjection exists by Query Predicate | HEAD | `/{projectKey}/product-projections` | `ByProjectKey\ProductProjections::head()` |
| Get ProductProjection by Key | GET | `/{projectKey}/product-projections/key={key}` | `ByProjectKey\ProductProjections\KeyKey::get()` |
| Check if ProductProjection exists by Key | HEAD | `/{projectKey}/product-projections/key={key}` | `ByProjectKey\ProductProjections\KeyKey::head()` |
| Get Variant Attributes | GET | `/{projectKey}/product-projections/key={key}/variant-attributes` | `ByProjectKey\ProductProjections\KeyKey\VariantAttributes::get()` |
| Product Projection Search with GET | GET | `/{projectKey}/product-projections/search` | `ByProjectKey\ProductProjections\Search::get()` |
| Query Suggestions | GET | `/{projectKey}/product-projections/suggest` | `ByProjectKey\ProductProjections\Suggest::get()` |
| Get ProductProjection by ID | GET | `/{projectKey}/product-projections/{ID}` | `ByProjectKey\ProductProjections::getByID()` |
| Check if ProductProjection exists by ID | HEAD | `/{projectKey}/product-projections/{ID}` | `ByProjectKey\ProductProjections::headByID()` |
| Get Variant Attributes | GET | `/{projectKey}/product-projections/{ID}/variant-attributes` | `ByProjectKey\ProductProjections\ByID\VariantAttributes::get()` |
| Query ProductSelections | GET | `/{projectKey}/product-selections` | `ByProjectKey\ProductSelections::get()` |
| Check if ProductSelection exists by Query Predicate | HEAD | `/{projectKey}/product-selections` | `ByProjectKey\ProductSelections::head()` |
| Create ProductSelection | POST | `/{projectKey}/product-selections` | `ByProjectKey\ProductSelections::post()` |
| Delete ProductSelection by Key | DELETE | `/{projectKey}/product-selections/key={key}` | `ByProjectKey\ProductSelections\KeyKey::delete()` |
| Get ProductSelection by Key | GET | `/{projectKey}/product-selections/key={key}` | `ByProjectKey\ProductSelections\KeyKey::get()` |
| Check if ProductSelection exists by Key | HEAD | `/{projectKey}/product-selections/key={key}` | `ByProjectKey\ProductSelections\KeyKey::head()` |
| Update ProductSelection by Key | POST | `/{projectKey}/product-selections/key={key}` | `ByProjectKey\ProductSelections\KeyKey::post()` |
| Query Products in ProductSelection by Key | GET | `/{projectKey}/product-selections/key={key}/products` | `ByProjectKey\ProductSelections\KeyKey\Products::get()` |
| Delete ProductSelection by ID | DELETE | `/{projectKey}/product-selections/{ID}` | `ByProjectKey\ProductSelections::deleteByID()` |
| Get ProductSelection by ID | GET | `/{projectKey}/product-selections/{ID}` | `ByProjectKey\ProductSelections::getByID()` |
| Check if ProductSelection exists by ID | HEAD | `/{projectKey}/product-selections/{ID}` | `ByProjectKey\ProductSelections::headByID()` |
| Update ProductSelection by ID | POST | `/{projectKey}/product-selections/{ID}` | `ByProjectKey\ProductSelections::postByID()` |
| Query Products in ProductSelection by ID | GET | `/{projectKey}/product-selections/{ID}/products` | `ByProjectKey\ProductSelections\ByID\Products::get()` |
| Query ProductTailoring | GET | `/{projectKey}/product-tailoring` | `ByProjectKey\ProductTailoring::get()` |
| Check if ProductTailoring exists by Query Predicate | HEAD | `/{projectKey}/product-tailoring` | `ByProjectKey\ProductTailoring::head()` |
| Create ProductTailoring | POST | `/{projectKey}/product-tailoring` | `ByProjectKey\ProductTailoring::post()` |
| Delete ProductTailoring by Key | DELETE | `/{projectKey}/product-tailoring/key={key}` | `ByProjectKey\ProductTailoring\KeyKey::delete()` |
| Get ProductTailoring by Key | GET | `/{projectKey}/product-tailoring/key={key}` | `ByProjectKey\ProductTailoring\KeyKey::get()` |
| Update ProductTailoring by Key | POST | `/{projectKey}/product-tailoring/key={key}` | `ByProjectKey\ProductTailoring\KeyKey::post()` |
| Delete ProductTailoring by ID | DELETE | `/{projectKey}/product-tailoring/{ID}` | `ByProjectKey\ProductTailoring::deleteByID()` |
| Get ProductTailoring by ID | GET | `/{projectKey}/product-tailoring/{ID}` | `ByProjectKey\ProductTailoring::getByID()` |
| Update ProductTailoring by ID | POST | `/{projectKey}/product-tailoring/{ID}` | `ByProjectKey\ProductTailoring::postByID()` |
| Query ProductTypes | GET | `/{projectKey}/product-types` | `ByProjectKey\ProductTypes::get()` |
| Check if ProductType exists by Query Predicate | HEAD | `/{projectKey}/product-types` | `ByProjectKey\ProductTypes::head()` |
| Create ProductType | POST | `/{projectKey}/product-types` | `ByProjectKey\ProductTypes::post()` |
| Delete ProductType by Key | DELETE | `/{projectKey}/product-types/key={key}` | `ByProjectKey\ProductTypes\KeyKey::delete()` |
| Get ProductType by Key | GET | `/{projectKey}/product-types/key={key}` | `ByProjectKey\ProductTypes\KeyKey::get()` |
| Check if ProductType exists by Key | HEAD | `/{projectKey}/product-types/key={key}` | `ByProjectKey\ProductTypes\KeyKey::head()` |
| Update ProductType by Key | POST | `/{projectKey}/product-types/key={key}` | `ByProjectKey\ProductTypes\KeyKey::post()` |
| Delete ProductType by ID | DELETE | `/{projectKey}/product-types/{ID}` | `ByProjectKey\ProductTypes::deleteByID()` |
| Get ProductType by ID | GET | `/{projectKey}/product-types/{ID}` | `ByProjectKey\ProductTypes::getByID()` |
| Check if ProductType exists by ID | HEAD | `/{projectKey}/product-types/{ID}` | `ByProjectKey\ProductTypes::headByID()` |
| Update ProductType by ID | POST | `/{projectKey}/product-types/{ID}` | `ByProjectKey\ProductTypes::postByID()` |
| Query Products | GET | `/{projectKey}/products` | `ByProjectKey\Products::get()` |
| Check if Product exists by Query Predicate | HEAD | `/{projectKey}/products` | `ByProjectKey\Products::head()` |
| Create Product | POST | `/{projectKey}/products` | `ByProjectKey\Products::post()` |
| Delete Product by Key | DELETE | `/{projectKey}/products/key={key}` | `ByProjectKey\Products\KeyKey::delete()` |
| Get Product by Key | GET | `/{projectKey}/products/key={key}` | `ByProjectKey\Products\KeyKey::get()` |
| Check if Product exists by Key | HEAD | `/{projectKey}/products/key={key}` | `ByProjectKey\Products\KeyKey::head()` |
| Update Product by Key | POST | `/{projectKey}/products/key={key}` | `ByProjectKey\Products\KeyKey::post()` |
| Query Product Selections for Product by Product Key | GET | `/{projectKey}/products/key={key}/product-selections` | `ByProjectKey\Products\KeyKey\ProductSelections::get()` |
| Search Products | POST | `/{projectKey}/products/search` | `ByProjectKey\Products\Search::post()` |
| Delete Product by ID | DELETE | `/{projectKey}/products/{ID}` | `ByProjectKey\Products::deleteByID()` |
| Get Product by ID | GET | `/{projectKey}/products/{ID}` | `ByProjectKey\Products::getByID()` |
| Check if Product exists by ID | HEAD | `/{projectKey}/products/{ID}` | `ByProjectKey\Products::headByID()` |
| Update Product by ID | POST | `/{projectKey}/products/{ID}` | `ByProjectKey\Products::postByID()` |
| Query Product Selections for Product by Product ID | GET | `/{projectKey}/products/{ID}/product-selections` | `ByProjectKey\Products\ByID\ProductSelections::get()` |
| Query QuoteRequests | GET | `/{projectKey}/quote-requests` | `ByProjectKey\QuoteRequests::get()` |
| Check if QuoteRequest exists by Query Predicate | HEAD | `/{projectKey}/quote-requests` | `ByProjectKey\QuoteRequests::head()` |
| Create QuoteRequest | POST | `/{projectKey}/quote-requests` | `ByProjectKey\QuoteRequests::post()` |
| Delete QuoteRequest by Key | DELETE | `/{projectKey}/quote-requests/key={key}` | `ByProjectKey\QuoteRequests\KeyKey::delete()` |
| Get QuoteRequest by Key | GET | `/{projectKey}/quote-requests/key={key}` | `ByProjectKey\QuoteRequests\KeyKey::get()` |
| Check if QuoteRequest exists by Key | HEAD | `/{projectKey}/quote-requests/key={key}` | `ByProjectKey\QuoteRequests\KeyKey::head()` |
| Update QuoteRequest by Key | POST | `/{projectKey}/quote-requests/key={key}` | `ByProjectKey\QuoteRequests\KeyKey::post()` |
| Delete QuoteRequest by ID | DELETE | `/{projectKey}/quote-requests/{ID}` | `ByProjectKey\QuoteRequests::deleteByID()` |
| Get QuoteRequest by ID | GET | `/{projectKey}/quote-requests/{ID}` | `ByProjectKey\QuoteRequests::getByID()` |
| Check if QuoteRequest exists by ID | HEAD | `/{projectKey}/quote-requests/{ID}` | `ByProjectKey\QuoteRequests::headByID()` |
| Update QuoteRequest by ID | POST | `/{projectKey}/quote-requests/{ID}` | `ByProjectKey\QuoteRequests::postByID()` |
| Query Quotes | GET | `/{projectKey}/quotes` | `ByProjectKey\Quotes::get()` |
| Check if Quote exists by Query Predicate | HEAD | `/{projectKey}/quotes` | `ByProjectKey\Quotes::head()` |
| Create Quote | POST | `/{projectKey}/quotes` | `ByProjectKey\Quotes::post()` |
| Delete Quote by Key | DELETE | `/{projectKey}/quotes/key={key}` | `ByProjectKey\Quotes\KeyKey::delete()` |
| Get Quote by Key | GET | `/{projectKey}/quotes/key={key}` | `ByProjectKey\Quotes\KeyKey::get()` |
| Check if Quote exists by Key | HEAD | `/{projectKey}/quotes/key={key}` | `ByProjectKey\Quotes\KeyKey::head()` |
| Update Quote by Key | POST | `/{projectKey}/quotes/key={key}` | `ByProjectKey\Quotes\KeyKey::post()` |
| Delete Quote by ID | DELETE | `/{projectKey}/quotes/{ID}` | `ByProjectKey\Quotes::deleteByID()` |
| Get Quote by ID | GET | `/{projectKey}/quotes/{ID}` | `ByProjectKey\Quotes::getByID()` |
| Check if Quote exists by ID | HEAD | `/{projectKey}/quotes/{ID}` | `ByProjectKey\Quotes::headByID()` |
| Update Quote by ID | POST | `/{projectKey}/quotes/{ID}` | `ByProjectKey\Quotes::postByID()` |
| Query RecurrencePolicies | GET | `/{projectKey}/recurrence-policies` | `ByProjectKey\RecurrencePolicies::get()` |
| Check if RecurrencePolicy exists by Query Predicate | HEAD | `/{projectKey}/recurrence-policies` | `ByProjectKey\RecurrencePolicies::head()` |
| Create RecurrencePolicy | POST | `/{projectKey}/recurrence-policies` | `ByProjectKey\RecurrencePolicies::post()` |
| Delete RecurrencePolicy by Key | DELETE | `/{projectKey}/recurrence-policies/key={key}` | `ByProjectKey\RecurrencePolicies\KeyKey::delete()` |
| Get RecurrencePolicy by Key | GET | `/{projectKey}/recurrence-policies/key={key}` | `ByProjectKey\RecurrencePolicies\KeyKey::get()` |
| Check if RecurrencePolicy exists by Key | HEAD | `/{projectKey}/recurrence-policies/key={key}` | `ByProjectKey\RecurrencePolicies\KeyKey::head()` |
| Update RecurrencePolicy by Key | POST | `/{projectKey}/recurrence-policies/key={key}` | `ByProjectKey\RecurrencePolicies\KeyKey::post()` |
| Delete RecurrencePolicy by ID | DELETE | `/{projectKey}/recurrence-policies/{ID}` | `ByProjectKey\RecurrencePolicies::deleteByID()` |
| Get RecurrencePolicy by ID | GET | `/{projectKey}/recurrence-policies/{ID}` | `ByProjectKey\RecurrencePolicies::getByID()` |
| Check if RecurrencePolicy exists by ID | HEAD | `/{projectKey}/recurrence-policies/{ID}` | `ByProjectKey\RecurrencePolicies::headByID()` |
| Update RecurrencePolicy by ID | POST | `/{projectKey}/recurrence-policies/{ID}` | `ByProjectKey\RecurrencePolicies::postByID()` |
| Query RecurringOrders | GET | `/{projectKey}/recurring-orders` | `ByProjectKey\RecurringOrders::get()` |
| Check if RecurringOrder exists by Query Predicate | HEAD | `/{projectKey}/recurring-orders` | `ByProjectKey\RecurringOrders::head()` |
| Create RecurringOrder | POST | `/{projectKey}/recurring-orders` | `ByProjectKey\RecurringOrders::post()` |
| Delete RecurringOrder by Key | DELETE | `/{projectKey}/recurring-orders/key={key}` | `ByProjectKey\RecurringOrders\KeyKey::delete()` |
| Get RecurringOrder by Key | GET | `/{projectKey}/recurring-orders/key={key}` | `ByProjectKey\RecurringOrders\KeyKey::get()` |
| Check if RecurringOrder exists by Key | HEAD | `/{projectKey}/recurring-orders/key={key}` | `ByProjectKey\RecurringOrders\KeyKey::head()` |
| Update RecurringOrder by Key | POST | `/{projectKey}/recurring-orders/key={key}` | `ByProjectKey\RecurringOrders\KeyKey::post()` |
| Delete RecurringOrder by ID | DELETE | `/{projectKey}/recurring-orders/{ID}` | `ByProjectKey\RecurringOrders::deleteByID()` |
| Get RecurringOrder by ID | GET | `/{projectKey}/recurring-orders/{ID}` | `ByProjectKey\RecurringOrders::getByID()` |
| Check if RecurringOrder exists by ID | HEAD | `/{projectKey}/recurring-orders/{ID}` | `ByProjectKey\RecurringOrders::headByID()` |
| Update RecurringOrder by ID | POST | `/{projectKey}/recurring-orders/{ID}` | `ByProjectKey\RecurringOrders::postByID()` |
| Query Reviews | GET | `/{projectKey}/reviews` | `ByProjectKey\Reviews::get()` |
| Check if Review exists by Query Predicate | HEAD | `/{projectKey}/reviews` | `ByProjectKey\Reviews::head()` |
| Create Review | POST | `/{projectKey}/reviews` | `ByProjectKey\Reviews::post()` |
| Delete Review by Key | DELETE | `/{projectKey}/reviews/key={key}` | `ByProjectKey\Reviews\KeyKey::delete()` |
| Get Review by Key | GET | `/{projectKey}/reviews/key={key}` | `ByProjectKey\Reviews\KeyKey::get()` |
| Check if Review exists by Key | HEAD | `/{projectKey}/reviews/key={key}` | `ByProjectKey\Reviews\KeyKey::head()` |
| Update Review by Key | POST | `/{projectKey}/reviews/key={key}` | `ByProjectKey\Reviews\KeyKey::post()` |
| Delete Review by ID | DELETE | `/{projectKey}/reviews/{ID}` | `ByProjectKey\Reviews::deleteByID()` |
| Get Review by ID | GET | `/{projectKey}/reviews/{ID}` | `ByProjectKey\Reviews::getByID()` |
| Check if Review exists by ID | HEAD | `/{projectKey}/reviews/{ID}` | `ByProjectKey\Reviews::headByID()` |
| Update Review by ID | POST | `/{projectKey}/reviews/{ID}` | `ByProjectKey\Reviews::postByID()` |
| Query ShippingMethods | GET | `/{projectKey}/shipping-methods` | `ByProjectKey\ShippingMethods::get()` |
| Check if ShippingMethod exists by Query Predicate | HEAD | `/{projectKey}/shipping-methods` | `ByProjectKey\ShippingMethods::head()` |
| Create ShippingMethod | POST | `/{projectKey}/shipping-methods` | `ByProjectKey\ShippingMethods::post()` |
| Delete ShippingMethod by Key | DELETE | `/{projectKey}/shipping-methods/key={key}` | `ByProjectKey\ShippingMethods\KeyKey::delete()` |
| Get ShippingMethod by Key | GET | `/{projectKey}/shipping-methods/key={key}` | `ByProjectKey\ShippingMethods\KeyKey::get()` |
| Check if ShippingMethod exists by Key | HEAD | `/{projectKey}/shipping-methods/key={key}` | `ByProjectKey\ShippingMethods\KeyKey::head()` |
| Update ShippingMethod by Key | POST | `/{projectKey}/shipping-methods/key={key}` | `ByProjectKey\ShippingMethods\KeyKey::post()` |
| Get matching ShippingMethods for a Cart | GET | `/{projectKey}/shipping-methods/matching-cart` | `ByProjectKey\ShippingMethods\MatchingCart::get()` |
| Check if matching ShippingMethod exists for a Cart | HEAD | `/{projectKey}/shipping-methods/matching-cart` | `ByProjectKey\ShippingMethods\MatchingCart::head()` |
| Get matching ShippingMethods for a Cart and Location | GET | `/{projectKey}/shipping-methods/matching-cart-location` | `ByProjectKey\ShippingMethods\MatchingCartLocation::get()` |
| Check if matching ShippingMethod exists for a Cart and Location | HEAD | `/{projectKey}/shipping-methods/matching-cart-location` | `ByProjectKey\ShippingMethods\MatchingCartLocation::head()` |
| Get matching ShippingMethods for a Location | GET | `/{projectKey}/shipping-methods/matching-location` | `ByProjectKey\ShippingMethods\MatchingLocation::get()` |
| Check if matching ShippingMethod exists for a Location | HEAD | `/{projectKey}/shipping-methods/matching-location` | `ByProjectKey\ShippingMethods\MatchingLocation::head()` |
| Get matching ShippingMethods for an OrderEdit | GET | `/{projectKey}/shipping-methods/matching-orderedit` | `ByProjectKey\ShippingMethods\MatchingOrderedit::get()` |
| Check if matching ShippingMethod exists for an Order Edit | HEAD | `/{projectKey}/shipping-methods/matching-orderedit` | `ByProjectKey\ShippingMethods\MatchingOrderedit::head()` |
| Delete ShippingMethod by ID | DELETE | `/{projectKey}/shipping-methods/{ID}` | `ByProjectKey\ShippingMethods::deleteByID()` |
| Get ShippingMethod by ID | GET | `/{projectKey}/shipping-methods/{ID}` | `ByProjectKey\ShippingMethods::getByID()` |
| Check if ShippingMethod exists by ID | HEAD | `/{projectKey}/shipping-methods/{ID}` | `ByProjectKey\ShippingMethods::headByID()` |
| Update ShippingMethod by ID | POST | `/{projectKey}/shipping-methods/{ID}` | `ByProjectKey\ShippingMethods::postByID()` |
| Query ShoppingLists | GET | `/{projectKey}/shopping-lists` | `ByProjectKey\ShoppingLists::get()` |
| Check if ShoppingList exists by Query Predicate | HEAD | `/{projectKey}/shopping-lists` | `ByProjectKey\ShoppingLists::head()` |
| Create ShoppingList | POST | `/{projectKey}/shopping-lists` | `ByProjectKey\ShoppingLists::post()` |
| Delete ShoppingList by Key | DELETE | `/{projectKey}/shopping-lists/key={key}` | `ByProjectKey\ShoppingLists\KeyKey::delete()` |
| Get ShoppingList by Key | GET | `/{projectKey}/shopping-lists/key={key}` | `ByProjectKey\ShoppingLists\KeyKey::get()` |
| Check if ShoppingList exists by Key | HEAD | `/{projectKey}/shopping-lists/key={key}` | `ByProjectKey\ShoppingLists\KeyKey::head()` |
| Update ShoppingList by Key | POST | `/{projectKey}/shopping-lists/key={key}` | `ByProjectKey\ShoppingLists\KeyKey::post()` |
| Delete ShoppingList by ID | DELETE | `/{projectKey}/shopping-lists/{ID}` | `ByProjectKey\ShoppingLists::deleteByID()` |
| Get ShoppingList by ID | GET | `/{projectKey}/shopping-lists/{ID}` | `ByProjectKey\ShoppingLists::getByID()` |
| Check if ShoppingList exists by ID | HEAD | `/{projectKey}/shopping-lists/{ID}` | `ByProjectKey\ShoppingLists::headByID()` |
| Update ShoppingList by ID | POST | `/{projectKey}/shopping-lists/{ID}` | `ByProjectKey\ShoppingLists::postByID()` |
| Query StagedQuotes | GET | `/{projectKey}/staged-quotes` | `ByProjectKey\StagedQuotes::get()` |
| Check if StagedQuote exists by Query Predicate | HEAD | `/{projectKey}/staged-quotes` | `ByProjectKey\StagedQuotes::head()` |
| Create StagedQuote | POST | `/{projectKey}/staged-quotes` | `ByProjectKey\StagedQuotes::post()` |
| Delete StagedQuote by Key | DELETE | `/{projectKey}/staged-quotes/key={key}` | `ByProjectKey\StagedQuotes\KeyKey::delete()` |
| Get StagedQuote by Key | GET | `/{projectKey}/staged-quotes/key={key}` | `ByProjectKey\StagedQuotes\KeyKey::get()` |
| Check if StagedQuote exists by Key | HEAD | `/{projectKey}/staged-quotes/key={key}` | `ByProjectKey\StagedQuotes\KeyKey::head()` |
| Update StagedQuote by Key | POST | `/{projectKey}/staged-quotes/key={key}` | `ByProjectKey\StagedQuotes\KeyKey::post()` |
| Delete StagedQuote by ID | DELETE | `/{projectKey}/staged-quotes/{ID}` | `ByProjectKey\StagedQuotes::deleteByID()` |
| Get StagedQuote by ID | GET | `/{projectKey}/staged-quotes/{ID}` | `ByProjectKey\StagedQuotes::getByID()` |
| Check if StagedQuote exists by ID | HEAD | `/{projectKey}/staged-quotes/{ID}` | `ByProjectKey\StagedQuotes::headByID()` |
| Update StagedQuote by ID | POST | `/{projectKey}/staged-quotes/{ID}` | `ByProjectKey\StagedQuotes::postByID()` |
| Query StandalonePrices | GET | `/{projectKey}/standalone-prices` | `ByProjectKey\StandalonePrices::get()` |
| Check if StandalonePrice exists by Query Predicate | HEAD | `/{projectKey}/standalone-prices` | `ByProjectKey\StandalonePrices::head()` |
| Create StandalonePrice | POST | `/{projectKey}/standalone-prices` | `ByProjectKey\StandalonePrices::post()` |
| Delete StandalonePrice by Key | DELETE | `/{projectKey}/standalone-prices/key={key}` | `ByProjectKey\StandalonePrices\KeyKey::delete()` |
| Get StandalonePrice by Key | GET | `/{projectKey}/standalone-prices/key={key}` | `ByProjectKey\StandalonePrices\KeyKey::get()` |
| Check if StandalonePrice exists by Key | HEAD | `/{projectKey}/standalone-prices/key={key}` | `ByProjectKey\StandalonePrices\KeyKey::head()` |
| Update StandalonePrice by Key | POST | `/{projectKey}/standalone-prices/key={key}` | `ByProjectKey\StandalonePrices\KeyKey::post()` |
| Delete StandalonePrice by ID | DELETE | `/{projectKey}/standalone-prices/{ID}` | `ByProjectKey\StandalonePrices::deleteByID()` |
| Get StandalonePrice by ID | GET | `/{projectKey}/standalone-prices/{ID}` | `ByProjectKey\StandalonePrices::getByID()` |
| Check if StandalonePrice exists by ID | HEAD | `/{projectKey}/standalone-prices/{ID}` | `ByProjectKey\StandalonePrices::headByID()` |
| Update StandalonePrice by ID | POST | `/{projectKey}/standalone-prices/{ID}` | `ByProjectKey\StandalonePrices::postByID()` |
| Query States | GET | `/{projectKey}/states` | `ByProjectKey\States::get()` |
| Check if State exists by Query Predicate | HEAD | `/{projectKey}/states` | `ByProjectKey\States::head()` |
| Create State | POST | `/{projectKey}/states` | `ByProjectKey\States::post()` |
| Delete State by Key | DELETE | `/{projectKey}/states/key={key}` | `ByProjectKey\States\KeyKey::delete()` |
| Get State by Key | GET | `/{projectKey}/states/key={key}` | `ByProjectKey\States\KeyKey::get()` |
| Check if State exists by Key | HEAD | `/{projectKey}/states/key={key}` | `ByProjectKey\States\KeyKey::head()` |
| Update State by Key | POST | `/{projectKey}/states/key={key}` | `ByProjectKey\States\KeyKey::post()` |
| Delete State by ID | DELETE | `/{projectKey}/states/{ID}` | `ByProjectKey\States::deleteByID()` |
| Get State by ID | GET | `/{projectKey}/states/{ID}` | `ByProjectKey\States::getByID()` |
| Check if State exists by ID | HEAD | `/{projectKey}/states/{ID}` | `ByProjectKey\States::headByID()` |
| Update State by ID | POST | `/{projectKey}/states/{ID}` | `ByProjectKey\States::postByID()` |
| Query Stores | GET | `/{projectKey}/stores` | `ByProjectKey\Stores::get()` |
| Check if Store exists by Query Predicate | HEAD | `/{projectKey}/stores` | `ByProjectKey\Stores::head()` |
| Create Store | POST | `/{projectKey}/stores` | `ByProjectKey\Stores::post()` |
| Delete Store by Key | DELETE | `/{projectKey}/stores/key={key}` | `ByProjectKey\Stores\KeyKey::delete()` |
| Get Store by Key | GET | `/{projectKey}/stores/key={key}` | `ByProjectKey\Stores\KeyKey::get()` |
| Check if Store exists by Key | HEAD | `/{projectKey}/stores/key={key}` | `ByProjectKey\Stores\KeyKey::head()` |
| Update Store by Key | POST | `/{projectKey}/stores/key={key}` | `ByProjectKey\Stores\KeyKey::post()` |
| Delete Store by ID | DELETE | `/{projectKey}/stores/{ID}` | `ByProjectKey\Stores::deleteByID()` |
| Get Store by ID | GET | `/{projectKey}/stores/{ID}` | `ByProjectKey\Stores::getByID()` |
| Check if Store exists by ID | HEAD | `/{projectKey}/stores/{ID}` | `ByProjectKey\Stores::headByID()` |
| Update Store by ID | POST | `/{projectKey}/stores/{ID}` | `ByProjectKey\Stores::postByID()` |
| Query Subscriptions | GET | `/{projectKey}/subscriptions` | `ByProjectKey\Subscriptions::get()` |
| Check if Subscription exists by Query Predicate | HEAD | `/{projectKey}/subscriptions` | `ByProjectKey\Subscriptions::head()` |
| Create Subscription | POST | `/{projectKey}/subscriptions` | `ByProjectKey\Subscriptions::post()` |
| Delete Subscription by Key | DELETE | `/{projectKey}/subscriptions/key={key}` | `ByProjectKey\Subscriptions\KeyKey::delete()` |
| Get Subscription by Key | GET | `/{projectKey}/subscriptions/key={key}` | `ByProjectKey\Subscriptions\KeyKey::get()` |
| Check if Subscription exists by Key | HEAD | `/{projectKey}/subscriptions/key={key}` | `ByProjectKey\Subscriptions\KeyKey::head()` |
| Update Subscription by Key | POST | `/{projectKey}/subscriptions/key={key}` | `ByProjectKey\Subscriptions\KeyKey::post()` |
| Delete Subscription by ID | DELETE | `/{projectKey}/subscriptions/{ID}` | `ByProjectKey\Subscriptions::deleteByID()` |
| Get Subscription by ID | GET | `/{projectKey}/subscriptions/{ID}` | `ByProjectKey\Subscriptions::getByID()` |
| Check if Subscription exists by ID | HEAD | `/{projectKey}/subscriptions/{ID}` | `ByProjectKey\Subscriptions::headByID()` |
| Update Subscription by ID | POST | `/{projectKey}/subscriptions/{ID}` | `ByProjectKey\Subscriptions::postByID()` |
| Get Health Status of Subscription by ID | GET | `/{projectKey}/subscriptions/{ID}/health` | `ByProjectKey\Subscriptions\ByID\Health::get()` |
| Query TaxCategories | GET | `/{projectKey}/tax-categories` | `ByProjectKey\TaxCategories::get()` |
| Check if TaxCategory exists by Query Predicate | HEAD | `/{projectKey}/tax-categories` | `ByProjectKey\TaxCategories::head()` |
| Create TaxCategory | POST | `/{projectKey}/tax-categories` | `ByProjectKey\TaxCategories::post()` |
| Delete TaxCategory by Key | DELETE | `/{projectKey}/tax-categories/key={key}` | `ByProjectKey\TaxCategories\KeyKey::delete()` |
| Get TaxCategory by Key | GET | `/{projectKey}/tax-categories/key={key}` | `ByProjectKey\TaxCategories\KeyKey::get()` |
| Check if TaxCategory exists by Key | HEAD | `/{projectKey}/tax-categories/key={key}` | `ByProjectKey\TaxCategories\KeyKey::head()` |
| Update TaxCategory by Key | POST | `/{projectKey}/tax-categories/key={key}` | `ByProjectKey\TaxCategories\KeyKey::post()` |
| Delete TaxCategory by ID | DELETE | `/{projectKey}/tax-categories/{ID}` | `ByProjectKey\TaxCategories::deleteByID()` |
| Get TaxCategory by ID | GET | `/{projectKey}/tax-categories/{ID}` | `ByProjectKey\TaxCategories::getByID()` |
| Check if TaxCategory exists by ID | HEAD | `/{projectKey}/tax-categories/{ID}` | `ByProjectKey\TaxCategories::headByID()` |
| Update TaxCategory by ID | POST | `/{projectKey}/tax-categories/{ID}` | `ByProjectKey\TaxCategories::postByID()` |
| Query Types | GET | `/{projectKey}/types` | `ByProjectKey\Types::get()` |
| Check if Type exists by Query Predicate | HEAD | `/{projectKey}/types` | `ByProjectKey\Types::head()` |
| Create Type | POST | `/{projectKey}/types` | `ByProjectKey\Types::post()` |
| Delete Type by Key | DELETE | `/{projectKey}/types/key={key}` | `ByProjectKey\Types\KeyKey::delete()` |
| Get Type by Key | GET | `/{projectKey}/types/key={key}` | `ByProjectKey\Types\KeyKey::get()` |
| Check if Type exists by Key | HEAD | `/{projectKey}/types/key={key}` | `ByProjectKey\Types\KeyKey::head()` |
| Update Type by Key | POST | `/{projectKey}/types/key={key}` | `ByProjectKey\Types\KeyKey::post()` |
| Delete Type by ID | DELETE | `/{projectKey}/types/{ID}` | `ByProjectKey\Types::deleteByID()` |
| Get Type by ID | GET | `/{projectKey}/types/{ID}` | `ByProjectKey\Types::getByID()` |
| Check if Type exists by ID | HEAD | `/{projectKey}/types/{ID}` | `ByProjectKey\Types::headByID()` |
| Update Type by ID | POST | `/{projectKey}/types/{ID}` | `ByProjectKey\Types::postByID()` |
| Query VariantProjections | GET | `/{projectKey}/variant-projections` | `ByProjectKey\VariantProjections::get()` |
| Check if VariantProjection exists by Query Predicate | HEAD | `/{projectKey}/variant-projections` | `ByProjectKey\VariantProjections::head()` |
| Get VariantProjection by Key | GET | `/{projectKey}/variant-projections/key={key}` | `ByProjectKey\VariantProjections\KeyKey::get()` |
| Check if VariantProjection exists by Key | HEAD | `/{projectKey}/variant-projections/key={key}` | `ByProjectKey\VariantProjections\KeyKey::head()` |
| Get VariantProjection by ID | GET | `/{projectKey}/variant-projections/{ID}` | `ByProjectKey\VariantProjections::getByID()` |
| Check if VariantProjection exists by ID | HEAD | `/{projectKey}/variant-projections/{ID}` | `ByProjectKey\VariantProjections::headByID()` |
| Query Variants | GET | `/{projectKey}/variants` | `ByProjectKey\Variants::get()` |
| Check if Variant exists by Query Predicate | HEAD | `/{projectKey}/variants` | `ByProjectKey\Variants::head()` |
| Create Variant | POST | `/{projectKey}/variants` | `ByProjectKey\Variants::post()` |
| Bulk Update Variants | POST | `/{projectKey}/variants/bulk` | `ByProjectKey\Variants\Bulk::post()` |
| Delete Variant by Key | DELETE | `/{projectKey}/variants/key={key}` | `ByProjectKey\Variants\KeyKey::delete()` |
| Get Variant by Key | GET | `/{projectKey}/variants/key={key}` | `ByProjectKey\Variants\KeyKey::get()` |
| Check if Variant exists by Key | HEAD | `/{projectKey}/variants/key={key}` | `ByProjectKey\Variants\KeyKey::head()` |
| Update Variant by Key | POST | `/{projectKey}/variants/key={key}` | `ByProjectKey\Variants\KeyKey::post()` |
| Delete Variant by ID | DELETE | `/{projectKey}/variants/{ID}` | `ByProjectKey\Variants::deleteByID()` |
| Get Variant by ID | GET | `/{projectKey}/variants/{ID}` | `ByProjectKey\Variants::getByID()` |
| Check if Variant exists by ID | HEAD | `/{projectKey}/variants/{ID}` | `ByProjectKey\Variants::headByID()` |
| Update Variant by ID | POST | `/{projectKey}/variants/{ID}` | `ByProjectKey\Variants::postByID()` |
| Query Zones | GET | `/{projectKey}/zones` | `ByProjectKey\Zones::get()` |
| Check if Zone exists by Query Predicate | HEAD | `/{projectKey}/zones` | `ByProjectKey\Zones::head()` |
| Create Zone | POST | `/{projectKey}/zones` | `ByProjectKey\Zones::post()` |
| Delete Zone by Key | DELETE | `/{projectKey}/zones/key={key}` | `ByProjectKey\Zones\KeyKey::delete()` |
| Get Zone by Key | GET | `/{projectKey}/zones/key={key}` | `ByProjectKey\Zones\KeyKey::get()` |
| Check if Zone exists by Key | HEAD | `/{projectKey}/zones/key={key}` | `ByProjectKey\Zones\KeyKey::head()` |
| Update Zone by Key | POST | `/{projectKey}/zones/key={key}` | `ByProjectKey\Zones\KeyKey::post()` |
| Delete Zone by ID | DELETE | `/{projectKey}/zones/{ID}` | `ByProjectKey\Zones::deleteByID()` |
| Get Zone by ID | GET | `/{projectKey}/zones/{ID}` | `ByProjectKey\Zones::getByID()` |
| Check if Zone exists by ID | HEAD | `/{projectKey}/zones/{ID}` | `ByProjectKey\Zones::headByID()` |
| Update Zone by ID | POST | `/{projectKey}/zones/{ID}` | `ByProjectKey\Zones::postByID()` |
