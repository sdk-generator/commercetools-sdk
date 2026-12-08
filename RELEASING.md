# Releasing commercetools SDK

**Status:** the root `VERSION` file records the release version.

- Package: https://packagist.org/packages/sdk-generator/commercetools-sdk
- Default branch: `master` (to be protected, with the required checks `test` and `validate`)
- PHP: `>=8.4`
- License: MIT for the SDK's own code, with third-party notices in `NOTICE.md`
- Source description: see `contract/SOURCE.md` for where it comes from and what was corrected
- Automated tests do not call the live service.

## Requirements

- Generate `src/` from the API contract with `sdk-generator 3.0.0`. The SDK requires `sdk-generator/sdk-runtime ^2.1.0` (namespace `SDKGenerator\Runtime`).

## Regenerating

```bash
git clone https://github.com/commercetools/commercetools-api-reference ct && git -C ct checkout d77630ebeffc5fce15e4629c72deb3fbe6f80803
git clone --branch v3.0.0 --depth 1 https://github.com/sdk-generator/sdk-generator && (cd sdk-generator && composer install)
php -d memory_limit=-1 sdk-generator/bin/generate-sdk.php --skip-unsupported ct/api-specs/api/api.raml build CommercetoolsSDK sdk-generator/commercetools-sdk
# Review the generated diff, preserving custom files and checking for unintended removals.
```

## Publishing

A release is requested only when the owner confirms it, and only when its work is finished and proven; versions are not published piecemeal.
The workflow `.github/workflows/release.yml` publishes **only after** a pull request that changes `VERSION` merges to `master`: it validates the manifest, installs dependencies, runs the syntax check and PHPUnit, audits dependencies, creates the immutable tag `vX.Y.Z` on that commit and publishes the GitHub Release. An existing tag is never moved.
