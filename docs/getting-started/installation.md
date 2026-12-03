# Installation

## Requirements

- PHP 8.2 or later, with the `json` extension
- An [API key](https://pro.dendreo.com/redirect/api)
- Your account identifier: what follows `pro.dendreo.com/` in the address of your Dendreo space

## Install the package

Install the SDK with [Composer](https://getcomposer.org/):

```bash
composer require dbout/dendreo-sdk-php:^2.0@RC
```

::: info Release candidate
Version 2 is a release candidate (`2.0.0-rc.1`): the class and method names are frozen. The stable release will follow if the next updates of the specification published by Dendreo do not change them. The `@RC` flag allows Composer to install it, and the stable release will be installed by `composer update` once published.
:::

Then make sure the Composer autoloader is loaded:

```php
require __DIR__ . '/vendor/autoload.php';
```

The HTTP requests are sent with [Guzzle](https://docs.guzzlephp.org), installed with the SDK.

## API v1

This SDK targets the **Dendreo API v2**. Some resources of the API v1 are not available in the API v2 yet, see [Resources](../resources/index.md#resources-not-available-yet).

For the API v1, install the version 1.x, documented in [its README](https://github.com/dimitriBouteille/dendreo-sdk-php/tree/v1.x):

```bash
composer require dbout/dendreo-sdk-php:^1.0
```

To move from 1.x to 2.0, see [Upgrade from 1.x](../upgrade.md).
