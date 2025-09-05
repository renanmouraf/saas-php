# SaaS PHP Template - Development Makefile

.PHONY: help install dev build clean test docker-up docker-down docker-build db-init

# Default target
help:
	@echo "Available commands:"
	@echo "  install     - Install PHP and Node dependencies"
	@echo "  dev         - Start development environment"
	@echo "  build       - Build for production"
	@echo "  clean       - Clean build artifacts"
	@echo "  test        - Run tests"
	@echo "  docker-up   - Start Docker development environment"
	@echo "  docker-down - Stop Docker development environment"
	@echo "  docker-build- Build Docker images"
	@echo "  db-init     - Initialize database"

# Install dependencies
install:
	composer install
	npm install

# Development
dev:
	npm run dev

# Production build
build:
	npm run build
	composer install --no-dev --optimize-autoloader

# Clean
clean:
	rm -rf node_modules vendor public/css/style.css
	composer clear-cache
	npm cache clean --force

# Testing
test:
	./vendor/bin/phpunit

# Docker commands
docker-up:
	docker-compose up -d

docker-down:
	docker-compose down

docker-build:
	docker-compose build

# Database
db-init:
	php database/init.php

# Full setup
setup: install db-init build
	@echo "Setup complete! Run 'make dev' to start development."

# Production deploy
deploy: build
	@echo "Ready for production deployment"
