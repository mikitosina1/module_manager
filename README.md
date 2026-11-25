# ModuleManager

An admin module for viewing and managing modules registered with `nwidart/laravel-modules`. It provides an admin UI component and authenticated admin API endpoints.

## Features

- List installed modules.
- Enable and disable a module.
- Delete a module through the module-management action.
- Read module settings and configure module access/permissions.
- Admin authorization, request validation, API Resources, service-layer helpers, and console commands.
- Blade UI components and module translations.

## API

Routes are under `/api/v1/admin/modules` and require `auth:sanctum` and `is_admin`:

| Method | Endpoint | Purpose | Access |
| --- | --- | --- | --- |
| `GET` | `/api/v1/admin/modules` | List modules | `auth:sanctum`, `is_admin` |
| `POST` | `/api/v1/admin/modules/{module}/enable` | Enable a module | `auth:sanctum`, `is_admin` |
| `POST` | `/api/v1/admin/modules/{module}/disable` | Disable a module | `auth:sanctum`, `is_admin` |
| `DELETE` | `/api/v1/admin/modules/{module}` | Delete a module | `auth:sanctum`, `is_admin` |
| `GET` | `/api/v1/admin/modules/{module}/settings` | Read settings | `auth:sanctum`, `is_admin` |
| `PUT` | `/api/v1/admin/modules/{module}/settings/access` | Update module access | `auth:sanctum`, `is_admin` |

The route service provider adds the `/api` prefix shown above. The host may add further prefixes. The module also has legacy web routes under `/admin/module`; inspect the route files and host route list when integrating those routes.

## Installation in a host application

Place the repository at `Modules/ModuleManager` in a Laravel host using `nwidart/laravel-modules`. The host must register the provider from `module.json` and provide the `is_admin` middleware alias.

```sh
git clone https://github.com/mikitosina1/module_manager.git Modules/ModuleManager
php artisan module:enable ModuleManager
php artisan migrate
```

Run Composer dependency installation from the host root. Build frontend assets through the host's Vite setup if using the module's frontend package. Review `package.json` and the host Vite configuration before adding or changing asset entries.

## Requirements and compatibility

The current module manifest declares PHP `^8.1`, Laravel `^10.10`, Laravel UI `^4.5`, and `nwidart/laravel-modules` `^10.0`. This module is also maintained inside a newer host application. Verify dependency compatibility in the target host before installing; use its Composer merge-plugin and lockfile rather than installing module dependencies independently.

Feature tests are under `Tests/Feature`. Run them using the host application's test bootstrap.
