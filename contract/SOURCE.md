# Source of the contract

- **What:** the commercetools Composable Commerce HTTP API reference, RAML 1.0: `api-specs/api/` of <https://github.com/commercetools/commercetools-api-reference>, commit `d77630ebeffc5fce15e4629c72deb3fbe6f80803` (2026-12-04).
- **Not copied here:** the repository states no license, so its files are not redistributed. Retrieve the pinned revision using the [regeneration commands](../RELEASING.md#regenerating).
- **OAuth scope alternatives.** The pinned categories RAML groups two scopes in one requirement on eight operations whose descriptions accept either scope. Apply the [contract patch](categories-oauth-alternatives.patch) to express each allowed scope as a separate security alternative. [Category API reference](https://docs.commercetools.com/api/projects/categories)
- **Generation.** Use the patched RAML and `--skip-unsupported`. The [Runtime 3 package](../README.md#what-it-covers) exposes 829 operations. The [Runtime 4 preview](../README.md#runtime-4-preview) exposes 834, with zero skipped operations in `api.raml`. The separate `oauth.raml` declares four token and introspection operations.
