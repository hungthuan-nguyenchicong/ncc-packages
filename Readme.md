# git

```json
"settings": {
"git.scanRepositories": ["../laravel-wp-local-packages"],
},
```

# laravel app

```json
"require": {
        "php": "^8.3",
        "laravel/framework": "^13.0",
        "laravel/tinker": "^3.0",
        "ncc/laravel-wp-local-packages": "*"
    },
    "repositories": [
        {
            "type": "path",
            "url": "../../laravel-wp-local-packages",
            "options": {
                "symlink": true
            }
        }
    ],

     "minimum-stability": "dev",
```

composer update

composer show ncc/\*

composer dump-autoload

composer show vendor/package-name

composer show jgrossi/corcel

## laravel app

```php
<?php

use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    \Ncc\RegisterServiceProvider::class
];

```
