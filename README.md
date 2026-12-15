# ModuleManager

An admin module for managing modules registered with `nwidart/laravel-modules`. It provides a React administration page, an authenticated API, and role-based access settings stored by the host application.

## Features

- List modules and enable, disable, or delete them.
- Configure per-role permissions for modules that declare a `*Permissions` class implementing the host's `ModulePermissions` contract.
- React module settings page and localized UI.

## API

All endpoints use `/api/v1/admin/modules` and require `auth:sanctum` plus `is_admin`.

| Method | Endpoint | Purpose |
| --- | --- | --- |
| `GET` | `/api/v1/admin/modules` | List modules |
| `POST` | `/api/v1/admin/modules/{module}/enable` | Enable a module |
| `POST` | `/api/v1/admin/modules/{module}/disable` | Disable a module |
| `DELETE` | `/api/v1/admin/modules/{module}` | Delete a module from disk |
| `GET` | `/api/v1/admin/modules/{module}/settings` | Read module permissions and roles |
| `PUT` | `/api/v1/admin/modules/{module}/settings/access` | Save role permissions |

Deleting a module removes its directory from the host project. Use the operation carefully and keep the module's independent Git repository backed up or remotely pushed.

## Install in a host

Clone this repository into `Modules/ModuleManager`. The host must use Laravel 13, PHP 8.4, and `nwidart/laravel-modules` 12. Install dependencies from the host root through its Composer merge plugin.

```sh
git clone https://github.com/mikitosina1/module_manager.git Modules/ModuleManager
ddev composer install
ddev artisan module:enable ModuleManager
ddev artisan migrate
ddev npm install
ddev npm run build
```

The host build discovers the module's React entry point when the module is enabled. The host must register the module provider from `module.json`, provide the `is_admin` middleware alias, and include the shared module settings tables/migrations. Run `php artisan route:list --path=api/v1/admin/modules` to inspect registered endpoints.

## Development

Feature tests are under `Tests/Feature`. Run them from the host application so they use the host bootstrap and database. Check `composer.json` and `module.json` for dependency and provider metadata.
