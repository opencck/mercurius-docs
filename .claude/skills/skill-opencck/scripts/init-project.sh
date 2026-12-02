#!/bin/bash
# Инициализация структуры папок для нового OpenCCK проекта

set -e

echo "Creating OpenCCK project structure..."

mkdir -p src/Domain/Entity
mkdir -p src/Domain/Factory
mkdir -p src/Domain/Repository
mkdir -p src/Domain/Strategy
mkdir -p src/Domain/Channel
mkdir -p src/App/Controller/Admin
mkdir -p src/App/Service
mkdir -p src/App/Event
mkdir -p src/App/Helper
mkdir -p src/Infrastructure/API/Handler
mkdir -p src/Infrastructure/API/Middleware
mkdir -p src/Infrastructure/API/Session
mkdir -p src/Infrastructure/Mapper
mkdir -p src/Infrastructure/Model
mkdir -p src/Infrastructure/Storage
mkdir -p src/Infrastructure/Module
mkdir -p src/Infrastructure/Task
mkdir -p test
mkdir -p public
mkdir -p storage
mkdir -p config

echo "Done. Now run: composer install && cp .env.example .env"
