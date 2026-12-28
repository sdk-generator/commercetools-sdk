# Changelog

## [0.6.0] — 2026-12-28

- **Breaking change.** Regenerate [all 834 operations](docs/OPERATIONS.md#operation-index) with SDK Generator 6.0.0. This release requires SDK Runtime 5, SDK Client 0.2 and Typed Array 2.
- Replace the previous configuration with `SDKRuntime\Connector` and import resources from `CommercetoolsSDK\Api`. See the [quick start](README.md#quick-start) and [upgrade notes](README.md#upgrading-from-050).
- Reuse matching inline enums and parameter groups. Check [enum imports](docs/OPERATIONS.md#enum-example) when upgrading.
- Update [DTO imports](docs/OPERATIONS.md#dto-imports). Named types follow the schema and inline types follow the route.
- Use a Runtime 5 connector to list categories with one project-scoped permission.
- Test the typed extension draft, its serialized triggers and the empty validation response.
- Include the four image uploads and the form-encoded product projection search.

## [0.5.0] — 2026-12-11

Regenerated from the same RAML revision against `sdk-generator/sdk-runtime ^3.0.0` and `sdk-generator/typed-array ^1.5.0`. All 829 generated operations remain available.

The categories contract now specifies separate OAuth alternatives where its descriptions accept either scope. A token with `view_categories` for the active project can list or read categories. [Contract patch](contract/SOURCE.md)

Routes with several path values now take generated `PathParams` classes with named arguments. Check imports for renamed enums and collections. For extension validation use `Enums\ResourceTypeIdEnum`, `Enums\ActionEnum`, `Collections\ActionEnumArray` and `Collections\Extension\TriggerArray`. See the [category example](README.md#quick-start) and [runtime migration guide](https://github.com/sdk-generator/sdk-runtime/blob/v3.0.0/docs/MIGRATING.md).

## [0.4.0] — 2026-12-08

Regenerated from the same API contract with sdk-generator 3.0.0 and requires `sdk-generator/sdk-runtime ^2.1.0`. Operations now take separate body, query, header and cookie arguments where the contract declares them. Review signatures and generated input classes when upgrading. The [input migration guide](https://github.com/sdk-generator/sdk-generator/blob/v3.0.0/docs/SEPARATE_INPUTS.md) lists the new locations and examples.

## [0.3.0] - 2026-12-04

- Regenerated against upstream RAML revision `d77630e`. Adds validation of extension drafts without creating an extension (requires `manage_extensions`); no operations were removed. The existing five unsupported operations remain out of scope.

## [0.2.0] — 2026-12-04

**Breaking: the runtime namespace is now `SDKGenerator\Runtime`** (it was `Dmorenof\SdkRuntime`). Requires `sdk-generator/sdk-runtime` `^2.0.0`. The SDK's own namespace (`CommercetoolsSDK\`) and its classes are unchanged, so code that only uses them keeps working. Code that names runtime classes directly (for example `ApiException`, `Security\SecurityCredentials` or `Transport\RetryPolicy`) changes `Dmorenof\SdkRuntime\` to `SDKGenerator\Runtime\`. No behavior change. `src/` is the same code with the new runtime namespace. It was generated before sdk-generator 1.19.0, so regenerating it with sdk-generator 2.0.0 would also switch its unions to marks (the 1.19.0 change); that is left for a separate release.

## [0.1.1] — 2026-12-03

New package name: `sdk-generator/commercetools-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/commercetools-sdk`. The package declares `replace: dmorenof/commercetools-sdk`, and `dmorenof/commercetools-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.1.0] — 2026-12-03

First version, generated with sdk-generator (commit `b529879`, the work that adds RAML input for real APIs) on sdk-runtime ^1.14.1. Generated from commercetools' published RAML API reference (commit `d1c4ba5`), unmodified, with 5 operations left out (image uploads and a deprecated form search). Checked by static analysis (PHPStan at the maximum level) and by loading every class; not run against a live project.
