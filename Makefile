.PHONY: setup setup-ddev autoload build migrate

setup: setup-ddev

setup-ddev: autoload build migrate

autoload: ## Refresh the host application's Composer autoloader
	ddev composer dump-autoload

build: ## Build the host frontend and regenerate enabled module entries
	ddev npm run build

migrate: ## Run host and enabled module migrations
	ddev artisan migrate
