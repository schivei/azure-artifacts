# schivei/azure-artifacts

[![Tests](https://github.com/schivei/azure-artifacts/actions/workflows/tests.yml/badge.svg)](https://github.com/schivei/azure-artifacts/actions/workflows/tests.yml)
[![Publish](https://github.com/schivei/azure-artifacts/actions/workflows/publish.yml/badge.svg)](https://github.com/schivei/azure-artifacts/actions/workflows/publish.yml)
[![CodeQL](https://github.com/schivei/azure-artifacts/actions/workflows/codeql.yml/badge.svg)](https://github.com/schivei/azure-artifacts/actions/workflows/codeql.yml)
[![Packagist](https://img.shields.io/packagist/v/schivei/azure-artifacts.svg)](https://packagist.org/packages/schivei/azure-artifacts)

Composer 2 plugin for installing Azure Artifacts Universal Packages (UPack) with Azure CLI.

## Installation

Install the plugin globally for Composer projects on the same machine:

```bash
composer global require schivei/azure-artifacts
```

Alternatively, install it in one Composer consumer project:

```bash
cd /path/to/consumer-project
composer require schivei/azure-artifacts
```

The plugin requires Composer 2 and Azure CLI. Authenticate with `az login` for interactive use, or set `AZURE_DEVOPS_EXT_PAT` to a valid Azure DevOps PAT in CI/CD. Never commit PAT credentials.

## Composer configuration

```json
{
  "repositories": [
    {
      "type": "azure-upack",
      "organization": "https://dev.azure.com/your-organization",
      "feed": "your-feed",
      "vendor": "your-vendor"
    }
  ],
  "require": {
    "your-vendor/your-package": "^1.0"
  }
}
```

The optional `project` key supports project-scoped feeds:

```json
{
  "type": "azure-upack",
  "organization": "https://dev.azure.com/your-organization",
  "feed": "your-feed",
  "project": "your-project",
  "vendor": "your-vendor"
}
```

Multiple `azure-upack` entries may be configured in one project. Package discovery is performed by Azure CLI and packages are restored into `vendor/<vendor>/<package>`.

## Authentication

Authenticate interactively with `az login`, or set `AZURE_DEVOPS_EXT_PAT` in CI/CD. Never commit organization-specific values or PAT secrets to source control.

## Development

```bash
composer install
composer validate --strict
php vendor/bin/phpunit
```

The GitHub Actions test workflow runs the suite through Docker for PHP 7.2 and PHP 8.4+, and natively on Windows for both versions. Publish workflows create GitHub Releases from semantic tags; Packagist updates can be handled by a GitHub webhook.
