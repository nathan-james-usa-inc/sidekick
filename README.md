# A collection of helper classes to make fighting the good fight easier

[![Latest release](https://img.shields.io/github/v/release/nathan-james-usa-inc/sidekick?label=release)](https://github.com/nathan-james-usa-inc/sidekick/releases)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/nathan-james-usa-inc/sidekick/run-tests.yml?branch=5.x&label=tests)](https://github.com/nathan-james-usa-inc/sidekick/actions/workflows/run-tests.yml)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/nathan-james-usa-inc/sidekick/php-cs-fixer.yml?branch=5.x&label=code%20style)](https://github.com/nathan-james-usa-inc/sidekick/actions/workflows/php-cs-fixer.yml)

Collection of helper classes to make fighting the good fight even easier.

## Installation

Once this fork has a `v5.0.0` tag, run these commands from the root of the project that uses Sidekick.

```bash
composer config repositories.sidekick vcs https://github.com/nathan-james-usa-inc/sidekick.git
composer require 'always-open/sidekick:^5.0'
```

The repository entry tells Composer to resolve `always-open/sidekick` from this fork. If your project already lists another repository that provides the package, place the fork first in the root `composer.json` repository list.

## Version support

Sidekick 5.0 requires PHP 8.1 or later in the PHP 8 series and supports Laravel 9 through 13. The test matrix uses these combinations.

| Laravel | PHP |
| --- | --- |
| 9 | 8.1, 8.2 |
| 10 | 8.1, 8.2, 8.3 |
| 11 | 8.2, 8.3, 8.4 |
| 12 | 8.2, 8.3, 8.4, 8.5 |
| 13 | 8.3, 8.4, 8.5, 8.6 |

Use Laravel 13.44 or later with PHP 8.6.

### Upgrading to Laravel 11.3 or later

Before upgrading to Laravel 11.3 or later, replace Sidekick's `ModelHasAttribute` trait on any Eloquent models that use it, including shared base models. Update calls to Sidekick's `hasAttribute()` to use `hasArrayableAttribute()`.

```diff
-use AlwaysOpen\Sidekick\Models\Traits\ModelHasAttribute;
+use AlwaysOpen\Sidekick\Models\Traits\ModelHasArrayableAttribute;

 class Example extends Model
 {
-    use ModelHasAttribute;
+    use ModelHasArrayableAttribute;
 }

-$model->hasAttribute('example');
+$model->hasArrayableAttribute('example');
```

The new method checks for a key in `attributesToArray()`. A visible key with a null value counts as present. A hidden key is excluded. You can make this change with Sidekick 5.0 while still using Laravel 9 or 10. The legacy trait remains available on those versions.

## Usage

### Helpers

#### String Helper
```php
$ids = AlwaysOpen\Helpers\Strings::stringIdsToCollection('1,3,45, asdf,66,1,45,3');
var_dump($ids);
```
#### Routes Helper
This helper stops redirect loops where a `url()->previous()` might be used but the user could have directly input the 
url so `previous` and `current` are the same. This helper stops that from happening while allowing you to specify where 
to go if that scenario happens.

If the user can edit user profiles and reach it from multiple screens the redirect response after saving might look like 
this:
```php
return response()->redirectTo(
    AlwaysOpen\Helpers\Routes::toRouteIfBackIsLoop('user.report')
);
```

Here the user will either go to their previous URL or get sent to the user report.


### Traits

#### ByName
Add the trait to your model:
```php
<?php

namespace App\Models;

namespace AlwaysOpen\Sidekick\Models\Traits\ByName;

class OrderStage extends Model
{
    use ByName;
    
    const NEXT_DAY = 'Next Day';
   ...
}
```
Use the trait to get the model by its name:
```php
$overnight = OrderStage::byName('overnight');
```

Works nicely when you're doing work with consts:
```php
$overnight = OrderStage::byName(OrderStage::NEXT_DAY);
```

#### CascadeUpdate
This trait is good if you need to update a last updated timestamp on related models such as a parent child relationship 
or line items on a document.

In the example class `Docuemnt` has multiple `LineItem` instances as children.

Within this exmaple you will need to override the `getRelationshipsToUpdate` method:
```php
class LineItem extends Model
{
    use CascadeUpdate;

    public function getRelationshipsToUpdate() : array
    {
        return [
            'Document',
        ];
    }

    public function CascadeUpdate() : HasOne
```

When an instance of LineItem is saved the `UPDATED_AT` column on the owner `Document` will be updated as well.

#### Ordered
This trait ensures that all instances have a sort column value that is next in line. Future TODO is to make it update 
other instances when one of their sort values is updated to keep all in proper order.


## Testing

```bash
composer test
```

The development container uses PHP 8.6. Set `INSTALL_XDEBUG=true` when building to opt into the Xdebug prerelease.

```bash
docker compose run --rm app composer update --prefer-dist
docker compose run --rm app composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review the security policy for reporting instructions. [Security policy](https://github.com/nathan-james-usa-inc/sidekick/security/policy)

## Credits

- [AlwaysOpen](https://github.com/always-open)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
