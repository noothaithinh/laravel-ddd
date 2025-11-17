# Laravel DDD + GraphQL + CQRS - Complete Guide

A production-ready Laravel application implementing **Domain-Driven Design (DDD)**, **GraphQL API**, and **Command Query Responsibility Segregation (CQRS)** patterns.

## 📋 Table of Contents

- [Overview](#overview)
- [Architecture](#architecture)
- [Module Structure](#module-structure)
- [Layer Diagrams](#layer-diagrams)
- [Flow Diagrams](#flow-diagrams)
- [Getting Started](#getting-started)
- [GraphQL API](#graphql-api)
- [Examples](#examples)
- [Design Patterns](#design-patterns)

---

## 🎯 Overview

This project demonstrates a clean, scalable architecture for building modern Laravel applications with:

- ✅ **Domain-Driven Design (DDD)** - Business logic isolation
- ✅ **CQRS Pattern** - Separated read/write operations
- ✅ **Dual API Interfaces** - GraphQL + REST API
- ✅ **Event-Driven Architecture** - Domain events for side effects
- ✅ **Value Objects** - Type safety and validation
- ✅ **Repository Pattern** - Data access abstraction
- ✅ **Clean Architecture** - Layer independence and testability

### Tech Stack

- **Laravel 10+** - PHP Framework
- **GraphQLite** - GraphQL library for PHP
- **nwidart/laravel-modules** - Modular architecture
- **SQLite** - Database (easily switchable)

### Key Features

- 🔵 **GraphQL API** at `/graphql` with GraphiQL playground
- 🟢 **REST API** at `/api/v1/products` with JSON responses
- 🎯 **Same business logic** serves both APIs
- 📦 **Modular structure** - easy to add new modules
- 🧪 **Highly testable** - mock any layer independently

---

## 🏗️ Architecture

### High-Level Architecture Diagram

```
```
┌─────────────────────────────────────────────────────────────────┐
│                      Interface Layer                             │
│                   (Presentation / API)                           │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ┌──────────────────────┐      ┌──────────────────────┐       │
│  │   GraphQL API        │      │     REST API         │       │
│  ├──────────────────────┤      ├──────────────────────┤       │
│  │                      │      │                      │       │
│  │  ProductQueryResolver│      │  ProductController   │       │
│  │  • product(id)       │      │  • index() GET       │       │
│  │  • products()        │      │  • show(id) GET      │       │
│  │                      │      │  • store() POST      │       │
│  │ ProductMutationRslvr │      │  • update() PUT      │       │
│  │  • createProduct     │      │  • destroy() DELETE  │       │
│  │  • updateProduct     │      │  • updateStock()     │       │
│  │  • deleteProduct     │      │                      │       │
│  │  • updateStock       │      │                      │       │
│  │                      │      │                      │       │
│  │  Types & Inputs      │      │  Requests & Resources│       │
│  │  • ProductType       │      │  • CreateProductReq  │       │
│  │  • CreateInput       │      │  • UpdateProductReq  │       │
│  │  • UpdateInput       │      │  • ProductResource   │       │
│  └──────────┬───────────┘      └──────────┬───────────┘       │
│             │                              │                    │
│             └──────────────┬───────────────┘                    │
│                            │                                    │
└────────────────────────────┼────────────────────────────────────┘
                             │
                             │ Both use same handlers
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│                        GraphQL Layer                             │
│  ┌──────────────────────┐      ┌──────────────────────┐        │
│  │  ProductQueryResolver │      │ ProductMutationResolver│       │
│  │   (Read Operations)   │      │  (Write Operations)   │       │
│  └──────────┬───────────┘      └──────────┬────────────┘       │
│             │                               │                     │
└─────────────┼───────────────────────────────┼────────────────────┘
              │                               │
              ▼                               ▼
┌─────────────────────────────────────────────────────────────────┐
│                     Application Layer (CQRS)                     │
│  ┌──────────────────────────┐  ┌──────────────────────────┐    │
│  │       Queries            │  │       Commands           │    │
│  │  ┌──────────────────┐   │  │  ┌──────────────────┐   │    │
│  │  │GetProductByIdQuery│   │  │  │CreateProductCommand│   │    │
│  │  │GetAllProductsQuery│   │  │  │UpdateProductCommand│   │    │
│  │  └────────┬─────────┘   │  │  │DeleteProductCommand│   │    │
│  │           │              │  │  └────────┬──────────┘   │    │
│  │           ▼              │  │           ▼              │    │
│  │  ┌──────────────────┐   │  │  ┌──────────────────┐   │    │
│  │  │  Query Handlers  │   │  │  │ Command Handlers │   │    │
│  │  │  (QueryHandlers/)│   │  │  │(CommandHandlers/)│   │    │
│  │  └────────┬─────────┘   │  │  └────────┬─────────┘   │    │
│  └───────────┼──────────────┘  └───────────┼─────────────┘    │
└──────────────┼─────────────────────────────┼───────────────────┘
               │                             │
               ▼                             ▼
┌─────────────────────────────────────────────────────────────────┐
│                        Domain Layer                              │
│  ┌────────────────────────────────────────────────────────┐    │
│  │              Product Aggregate (Root)                   │    │
│  │  ┌──────────────────────────────────────────────┐     │    │
│  │  │ Business Rules & Invariants                   │     │    │
│  │  │ - create(), updateDetails(), updateStock()    │     │    │
│  │  │ - increaseStock(), decreaseStock()            │     │    │
│  │  │ - activate(), deactivate(), delete()          │     │    │
│  │  └──────────────────────────────────────────────┘     │    │
│  │                                                         │    │
│  │  Value Objects:                                        │    │
│  │  ┌──────────┐ ┌─────────────┐ ┌──────┐              │    │
│  │  │ProductId │ │ProductName  │ │Money │              │    │
│  │  └──────────┘ └─────────────┘ └──────┘              │    │
│  │                                                         │    │
│  │  Domain Events:                                        │    │
│  │  [ProductCreated] [ProductUpdated] [ProductDeleted]   │    │
│  └────────────────────────────────────────────────────────┘    │
│                                                                  │
│  Repository Interface: ProductRepositoryInterface               │
└─────────────────────────┬────────────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────────┐
│                    Infrastructure Layer                          │
│  ┌──────────────────────────────────────────────────────┐      │
│  │           EloquentProductRepository                   │      │
│  │  (Repository Interface Implementation)               │      │
│  └────────────────────┬─────────────────────────────────┘      │
│                       │                                          │
│                       ▼                                          │
│  ┌──────────────────────────────────────────────────────┐      │
│  │              ProductModel (Eloquent)                  │      │
│  │                  (Database)                           │      │
│  └──────────────────────────────────────────────────────┘      │
│                                                                  │
│  Event Handlers:                                                │
│  [ProductCreatedHandler] [ProductUpdatedHandler]                │
└─────────────────────────────────────────────────────────────────┘
```

### Naming Conventions

| Concept | Pattern | Example |
|---------|---------|---------|
| **Aggregate** | `{Name}` | `Product` |
| **Database Model** | `{Name}Model` | `ProductModel` |
| **GraphQL Type** | `{Name}Type` | `ProductType` |
| **Value Object** | `{Concept}` | `ProductName`, `Money` |
| **Command** | `{Action}{Name}Command` | `CreateProductCommand` |
| **Query** | `Get{Name}Query` | `GetProductByIdQuery` |
| **Handler** | `{Command/Query}Handler` | `CreateProductHandler` |

---

## 📂 Module Structure

```
Modules/Product/
│
├── Routes/
│   └── api.php                         # REST API Routes
│
├── composer.json
│   ├── 📁 Aggregates/
│   │   └── Product.php                 # ⭐ Aggregate Root
│   ├── 📁 Events/
│   │   ├── DomainEvent.php
│   │   ├── ProductCreated.php
│   │   ├── ProductUpdated.php
│   │   └── ProductDeleted.php
│   ├── 📁 Repositories/
│   │   └── ProductRepositoryInterface.php
│   └── 📁 ValueObjects/
│       ├── ProductId.php
│       ├── ProductName.php
│       ├── ProductDescription.php
│       └── Money.php
│
├── 📁 Application/                     # Use Cases (CQRS)
│   ├── 📁 Commands/                    # Write Operations
│   │   ├── CreateProductCommand.php
│   │   ├── UpdateProductCommand.php
│   │   ├── DeleteProductCommand.php
│   │   └── UpdateStockCommand.php
│   ├── 📁 CommandHandlers/             # Command Handlers
│   │   ├── CreateProductHandler.php
│   │   ├── UpdateProductHandler.php
│   │   ├── DeleteProductHandler.php
│   │   └── UpdateStockHandler.php
│   ├── 📁 Queries/                     # Read Operations
│   │   ├── GetProductByIdQuery.php
│   │   └── GetAllProductsQuery.php
│   ├── 📁 QueryHandlers/               # Query Handlers
│   │   ├── GetProductByIdHandler.php
│   │   └── GetAllProductsHandler.php
│   └── 📁 DTOs/
│       └── ProductDTO.php              # Output only
│
├── 📁 Infrastructure/                  # Technical Implementation
│   ├── 📁 Models/
│   │   └── ProductModel.php            # 💾 Eloquent Model
│   ├── 📁 Repositories/
│   │   └── EloquentProductRepository.php
│   └── 📁 EventHandlers/
│       ├── ProductCreatedEventHandler.php
│       ├── ProductUpdatedEventHandler.php
│       └── ProductDeletedEventHandler.php
│
├── 📁 Interface/                        # API Layer (Presentation)
│   ├── 📁 GraphQL/                     # GraphQL API
│   │   ├── 📁 Types/
│   │   │   └── ProductType.php         # GraphQL Output Type
│   │   ├── 📁 Inputs/
│   │   │   ├── CreateProductInput.php
│   │   │   └── UpdateProductInput.php
│   │   └── 📁 Resolvers/
│   │       ├── ProductQueryResolver.php     # 🔍 GraphQL Queries
│   │       └── ProductMutationResolver.php  # ✏️ GraphQL Mutations
│   └── 📁 API/                         # REST API
│       ├── 📁 Controllers/
│       │   └── ProductController.php        # 🎮 REST Controller
│       ├── 📁 Requests/
│       │   ├── CreateProductRequest.php     # Validation
│       │   ├── UpdateProductRequest.php
│       │   └── UpdateStockRequest.php
│       └── 📁 Resources/
│           └── ProductResource.php          # JSON Response Format
│
├── 📁 Providers/
│   └── ProductServiceProvider.php
│
├── 📁 Config/
│   └── config.php
│
├── 📁 Database/
│   └── 📁 Migrations/
│       └── 2024_01_01_000000_create_products_table.php
│
├── 📁 Routes/
│   └── api.php                         # REST API Routes
├── module.json
└── README.md
```

---

## 🎨 Layer Diagrams

### 1. Domain Layer (Business Logic)

```
┌─────────────────────────────────────────────────────────────┐
│                      Domain Layer                            │
│                   (Business Logic Core)                      │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ┌────────────────────────────────────────────────────┐    │
│  │         Product Aggregate (Root Entity)            │    │
│  ├────────────────────────────────────────────────────┤    │
│  │                                                     │    │
│  │  State:                                            │    │
│  │  - ProductId id                                    │    │
│  │  - ProductName name                                │    │
│  │  - ProductDescription description                  │    │
│  │  - Money price                                     │    │
│  │  - int stock                                       │    │
│  │  - bool isActive                                   │    │
│  │  - DateTimeImmutable createdAt/updatedAt           │    │
│  │                                                     │    │
│  │  Behaviors:                                        │    │
│  │  + create()                                        │    │
│  │  + updateDetails()                                 │    │
│  │  + updateStock()                                   │    │
│  │  + increaseStock()                                 │    │
│  │  + decreaseStock()                                 │    │
│  │  + activate()                                      │    │
│  │  + deactivate()                                    │    │
│  │  + delete()                                        │    │
│  │                                                     │    │
│  │  Invariants Enforced:                              │    │
│  │  ✓ Stock cannot be negative                       │    │
│  │  ✓ Price must be positive                         │    │
│  │  ✓ Name must be 3-255 characters                  │    │
│  └────────────────────────────────────────────────────┘    │
│                                                              │
│  ┌──────────────────────────────────────────────────┐      │
│  │            Value Objects                          │      │
│  ├──────────────────────────────────────────────────┤      │
│  │                                                   │      │
│  │  ProductId (UUID)                                │      │
│  │  ├─ Immutable                                    │      │
│  │  └─ Unique identifier                            │      │
│  │                                                   │      │
│  │  ProductName (string)                            │      │
│  │  ├─ Min: 3 chars                                 │      │
│  │  └─ Max: 255 chars                               │      │
│  │                                                   │      │
│  │  ProductDescription (string)                     │      │
│  │  └─ Max: 5000 chars                              │      │
│  │                                                   │      │
│  │  Money (amount + currency)                       │      │
│  │  ├─ Amount >= 0                                  │      │
│  │  ├─ Currency validation                          │      │
│  │  └─ Math operations                              │      │
│  └──────────────────────────────────────────────────┘      │
│                                                              │
│  ┌──────────────────────────────────────────────────┐      │
│  │            Domain Events                          │      │
│  ├──────────────────────────────────────────────────┤      │
│  │  • ProductCreated                                │      │
│  │  • ProductUpdated                                │      │
│  │  • ProductDeleted                                │      │
│  └──────────────────────────────────────────────────┘      │
│                                                              │
│  ┌──────────────────────────────────────────────────┐      │
│  │         Repository Interface                      │      │
│  ├──────────────────────────────────────────────────┤      │
│  │  + save(Product)                                 │      │
│  │  + findById(ProductId): ?Product                 │      │
│  │  + findAll(page, perPage): Product[]             │      │
│  │  + delete(ProductId)                             │      │
│  │  + exists(ProductId): bool                       │      │
│  └──────────────────────────────────────────────────┘      │
│                                                              │
└──────────────────────────────────────────────────────────────┘
```

### 2. Application Layer (CQRS)

```
┌─────────────────────────────────────────────────────────────┐
│                    Application Layer                         │
│              (Use Cases - CQRS Pattern)                      │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ┌─────────────────────┐      ┌──────────────────────┐     │
│  │   Commands (Write)  │      │   Queries (Read)     │     │
│  ├─────────────────────┐      ├──────────────────────┤     │
│  │                     │      │                      │     │
│  │ CreateProduct       │      │ GetProductById       │     │
│  │ UpdateProduct       │      │ GetAllProducts       │     │
│  │ DeleteProduct       │      │                      │     │
│  │ UpdateStock         │      │                      │     │
│  │                     │      │                      │     │
│  └──────────┬──────────┘      └──────────┬───────────┘     │
│             │                             │                  │
│             ▼                             ▼                  │
│  ┌─────────────────────┐      ┌──────────────────────┐     │
│  │  Command Handlers   │      │   Query Handlers     │     │
│  │ (CommandHandlers/)  │      │  (QueryHandlers/)    │     │
│  ├─────────────────────┤      ├──────────────────────┤     │
│  │                     │      │                      │     │
│  │ • Uses Repository   │      │ • Uses Repository    │     │
│  │ • Modifies Domain   │      │ • Returns DTOs       │     │
│  │ • Dispatches Events │      │ • No side effects    │     │
│  │ • Returns DTOs      │      │                      │     │
│  │                     │      │                      │     │
│  └─────────────────────┘      └──────────────────────┘     │
│                                                              │
│  ┌──────────────────────────────────────────────────┐      │
│  │           Data Transfer Objects (DTOs)            │      │
│  ├──────────────────────────────────────────────────┤      │
│  │  ProductDTO                                      │      │
│  │  ├─ id                                           │      │
│  │  ├─ name                                         │      │
│  │  ├─ description                                  │      │
│  │  ├─ price                                        │      │
│  │  ├─ currency                                     │      │
│  │  ├─ stock                                        │      │
│  │  ├─ isActive                                     │      │
│  │  ├─ createdAt                                    │      │
│  │  └─ updatedAt                                    │      │
│  └──────────────────────────────────────────────────┘      │
│                                                              │
└──────────────────────────────────────────────────────────────┘

CQRS Benefits:
├─ Separation of Concerns (CommandHandlers vs QueryHandlers)
├─ Optimized Read/Write Models
├─ Scalability (different databases)
└─ Clear Intent
```

### 3. Infrastructure Layer

```
┌─────────────────────────────────────────────────────────────┐
│                  Infrastructure Layer                        │
│               (Technical Implementation)                     │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ┌──────────────────────────────────────────────────┐      │
│  │      EloquentProductRepository                    │      │
│  │  (implements ProductRepositoryInterface)          │      │
│  ├──────────────────────────────────────────────────┤      │
│  │                                                   │      │
│  │  Responsibilities:                               │      │
│  │  • Domain ↔ Database mapping                     │      │
│  │  • CRUD operations                               │      │
│  │  • Aggregate reconstitution                      │      │
│  │                                                   │      │
│  │  Methods:                                        │      │
│  │  + save(Product): void                           │      │
│  │  + findById(ProductId): ?Product                 │      │
│  │  + findAll(page, perPage): Product[]             │      │
│  │  + delete(ProductId): void                       │      │
│  │  + toDomain(ProductModel): Product               │      │
│  │                                                   │      │
│  └───────────────────┬──────────────────────────────┘      │
│                      │                                       │
│                      ▼                                       │
│  ┌──────────────────────────────────────────────────┐      │
│  │           ProductModel (Eloquent)                 │      │
│  ├──────────────────────────────────────────────────┤      │
│  │                                                   │      │
│  │  Table: products                                 │      │
│  │                                                   │      │
│  │  Columns:                                        │      │
│  │  • id (UUID, PK)                                 │      │
│  │  • name (string)                                 │      │
│  │  • description (text, nullable)                  │      │
│  │  • price (decimal)                               │      │
│  │  • currency (string)                             │      │
│  │  • stock (integer)                               │      │
│  │  • is_active (boolean)                           │      │
│  │  • created_at (timestamp)                        │      │
│  │  • updated_at (timestamp)                        │      │
│  │                                                   │      │
│  └──────────────────────────────────────────────────┘      │
│                                                              │
│  ┌──────────────────────────────────────────────────┐      │
│  │            Event Handlers                         │      │
│  ├──────────────────────────────────────────────────┤      │
│  │                                                   │      │
│  │  ProductCreatedEventHandler                      │      │
│  │  ├─ Logging                                      │      │
│  │  ├─ Notifications                                │      │
│  │  └─ External sync                                │      │
│  │                                                   │      │
│  │  ProductUpdatedEventHandler                      │      │
│  │  ├─ Cache invalidation                           │      │
│  │  └─ Search index update                          │      │
│  │                                                   │      │
│  │  ProductDeletedEventHandler                      │      │
│  │  ├─ Cleanup                                      │      │
│  │  └─ Archive                                      │      │
│  │                                                   │      │
│  └──────────────────────────────────────────────────┘      │
│                                                              │
└──────────────────────────────────────────────────────────────┘
```

### 4. GraphQL Layer

```
┌─────────────────────────────────────────────────────────────┐
│                      GraphQL Layer                           │
│                   (API Interface)                            │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ┌──────────────────────────────────────────────────┐      │
│  │              ProductType                          │      │
│  │         (GraphQL Output Type)                     │      │
│  ├──────────────────────────────────────────────────┤      │
│  │  Fields:                                         │      │
│  │  • id: ID!                                       │      │
│  │  • name: String!                                 │      │
│  │  • description: String                           │      │
│  │  • price: Float!                                 │      │
│  │  • currency: String!                             │      │
│  │  • stock: Int!                                   │      │
│  │  • isActive: Boolean!                            │      │
│  │  • createdAt: String!                            │      │
│  │  • updatedAt: String!                            │      │
│  │  • formattedPrice: String! (computed)            │      │
│  │  • isInStock: Boolean! (computed)                │      │
│  └──────────────────────────────────────────────────┘      │
│                                                              │
│  ┌─────────────────────┐  ┌──────────────────────┐        │
│  │   Input Types       │  │   Input Types        │        │
│  ├─────────────────────┤  ├──────────────────────┤        │
│  │CreateProductInput   │  │UpdateProductInput    │        │
│  │  • name             │  │  • id                │        │
│  │  • description      │  │  • name              │        │
│  │  • price            │  │  • description       │        │
│  │  • currency         │  │  • price             │        │
│  │  • stock            │  │  • currency          │        │
│  └─────────────────────┘  └──────────────────────┘        │
│                                                              │
│  ┌──────────────────────────────────────────────────┐      │
│  │        ProductQueryResolver                       │      │
│  │           (Read Operations)                       │      │
│  ├──────────────────────────────────────────────────┤      │
│  │                                                   │      │
│  │  Queries:                                        │      │
│  │  • product(id: ID!): ProductType                 │      │
│  │  • products(page: Int, perPage: Int):            │      │
│  │      [ProductType!]!                             │      │
│  │                                                   │      │
│  │  Flow:                                           │      │
│  │  GraphQL Request → Query → Handler → DTO        │      │
│  │                                                   │      │
│  └──────────────────────────────────────────────────┘      │
│                                                              │
│  ┌──────────────────────────────────────────────────┐      │
│  │       ProductMutationResolver                     │      │
│  │          (Write Operations)                       │      │
│  ├──────────────────────────────────────────────────┤      │
│  │                                                   │      │
│  │  Mutations:                                      │      │
│  │  • createProduct(input): ProductType             │      │
│  │  • updateProduct(input): ProductType             │      │
│  │  • deleteProduct(id: ID!): Boolean               │      │
│  │  • updateProductStock(id, stock): ProductType    │      │
│  │                                                   │      │
│  │  Flow:                                           │      │
│  │  GraphQL Request → Command → Handler → DTO      │      │
│  │                                                   │      │
│  └──────────────────────────────────────────────────┘      │
│                                                              │
└──────────────────────────────────────────────────────────────┘
```

---

## 🔄 Flow Diagrams

### Create Product Flow (Mutation)

```
┌──────────┐
│  Client  │
│ (GraphQL)│
└────┬─────┘
     │
     │ mutation createProduct(input: {...})
     ▼
┌────────────────────────────┐
│ ProductMutationResolver    │
│ • createProduct(input)     │
└────────┬───────────────────┘
         │
         │ Create CreateProductCommand
         ▼
┌────────────────────────────┐
│  CreateProductHandler      │
│  • Validates input         │
└────────┬───────────────────┘
         │
         │ Create Product Aggregate
         ▼
┌────────────────────────────┐
│   Product::create()        │
│  • Apply business rules    │
│  • Create value objects    │
│  • Record domain event     │
└────────┬───────────────────┘
         │
         │ Return Product aggregate
         ▼
┌────────────────────────────┐
│ CreateProductHandler       │
│ • repository->save()       │
└────────┬───────────────────┘
         │
         │ Save to database
         ▼
┌────────────────────────────┐
│ EloquentProductRepository  │
│ • Map domain → database    │
│ • ProductModel::create()   │
└────────┬───────────────────┘
         │
         │ Database saved
         ▼
┌────────────────────────────┐
│ CreateProductHandler       │
│ • Dispatch domain events   │
└────────┬───────────────────┘
         │
         │ event(ProductCreated)
         ▼
┌────────────────────────────┐
│ ProductCreatedEventHandler │
│ • Log creation             │
│ • Send notifications       │
│ • Update cache             │
└────────┬───────────────────┘
         │
         │ Return ProductDTO
         ▼
┌────────────────────────────┐
│ ProductMutationResolver    │
│ • Convert DTO → ProductType│
└────────┬───────────────────┘
         │
         │ Return GraphQL response
         ▼
┌────────────────────────────┐
│  Client receives:          │
│  {                         │
│    "id": "uuid...",        │
│    "name": "...",          │
│    "price": 999.99         │
│  }                         │
└────────────────────────────┘
```

### Query Product Flow

```
┌──────────┐
│  Client  │
│ (GraphQL)│
└────┬─────┘
     │
     │ query product(id: "...")
     ▼
┌────────────────────────────┐
│  ProductQueryResolver      │
│  • getProduct(id)          │
└────────┬───────────────────┘
         │
         │ Create GetProductByIdQuery
         ▼
┌────────────────────────────┐
│  GetProductByIdHandler     │
│  • Process query           │
└────────┬───────────────────┘
         │
         │ repository->findById()
         ▼
┌────────────────────────────┐
│ EloquentProductRepository  │
│ • Query database           │
│ • ProductModel::find()     │
└────────┬───────────────────┘
         │
         │ Found ProductModel
         ▼
┌────────────────────────────┐
│ EloquentProductRepository  │
│ • toDomain()               │
│ • Reconstitute aggregate   │
└────────┬───────────────────┘
         │
         │ Return Product aggregate
         ▼
┌────────────────────────────┐
│  GetProductByIdHandler     │
│  • Convert to ProductDTO   │
└────────┬───────────────────┘
         │
         │ Return ProductDTO
         ▼
┌────────────────────────────┐
│  ProductQueryResolver      │
│  • Convert DTO → ProductType│
└────────┬───────────────────┘
         │
         │ Return GraphQL response
         ▼
┌────────────────────────────┐
│  Client receives:          │
│  {                         │
│    "id": "uuid...",        │
│    "name": "...",          │
│    "formattedPrice": "..." │
│  }                         │
└────────────────────────────┘
```

### Event Flow Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                    Domain Event Flow                         │
└─────────────────────────────────────────────────────────────┘

  Aggregate Action
       │
       ▼
┌──────────────┐
│ recordEvent()│  Store event internally
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Handler      │  After save/update
└──────┬───────┘
       │
       ▼
┌──────────────┐
│pullEvents()  │  Get recorded events
└──────┬───────┘
       │
       ▼
┌──────────────┐
│event(Event)  │  Laravel event dispatcher
└──────┬───────┘
       │
       ├──────────────────┬──────────────────┬──────────────────┐
       │                  │                  │                  │
       ▼                  ▼                  ▼                  ▼
┌──────────────┐   ┌──────────────┐   ┌──────────────┐   ┌──────────────┐
│ EventHandler │   │ EventHandler │   │ EventHandler │   │ EventHandler │
│   (Logging)  │   │  (Cache)     │   │(Notification)│   │  (Sync)      │
└──────────────┘   └──────────────┘   └──────────────┘   └──────────────┘
```

---

## 🚀 Getting Started

### Prerequisites

- PHP 8.1+
- Composer
- SQLite (or any database)

### Installation

1. **Clone the repository**
```bash
git clone <your-repo>
cd laravel-ddd
```

2. **Install dependencies**
```bash
composer install
```

3. **Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Run migrations**
```bash
php artisan migrate
```

5. **Enable the Product module**
```bash
php artisan module:enable Product
```

6. **Start the server**
```bash
php artisan serve
```

7. **Access GraphiQL**
```
http://127.0.0.1:8000/graphiql
```

---

## 📡 API Documentation

### 🔵 GraphQL API

#### Endpoints

- **GraphQL Endpoint**: `http://127.0.0.1:8000/graphql`
- **GraphiQL Playground**: `http://127.0.0.1:8000/graphiql`

#### Schema Overview

##### Queries (Read)
```graphql
type Query {
  product(id: ID!): ProductType
  products(page: Int, perPage: Int): [ProductType!]!
}
```

##### Mutations (Write)
```graphql
type Mutation {
  createProduct(input: CreateProductInput!): ProductType!
  updateProduct(input: UpdateProductInput!): ProductType!
  deleteProduct(id: ID!): Boolean!
  updateProductStock(id: ID!, stock: Int!): ProductType!
}
```

##### Types
```graphql
type ProductType {
  id: ID!
  name: String!
  description: String
  price: Float!
  currency: String!
  stock: Int!
  isActive: Boolean!
  createdAt: String!
  updatedAt: String!
  formattedPrice: String!
  isInStock: Boolean!
}

input CreateProductInput {
  name: String!
  description: String
  price: Float!
  currency: String = "USD"
  stock: Int = 0
}

input UpdateProductInput {
  id: ID!
  name: String!
  description: String
  price: Float!
  currency: String = "USD"
}
```

### 🟢 REST API

#### Base URL
```
http://127.0.0.1:8000/api/v1
```

#### Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/products` | List all products (paginated) |
| `GET` | `/products/{id}` | Get single product |
| `POST` | `/products` | Create new product |
| `PUT` | `/products/{id}` | Update product |
| `DELETE` | `/products/{id}` | Delete product |
| `PATCH` | `/products/{id}/stock` | Update stock |

#### Request/Response Examples

##### Create Product (POST)
```bash
curl -X POST http://127.0.0.1:8000/api/v1/products \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Laptop",
    "description": "High-performance laptop",
    "price": 1299.99,
    "currency": "USD",
    "stock": 50
  }'
```

Response:
```json
{
  "data": {
    "id": "uuid-here",
    "name": "Laptop",
    "description": "High-performance laptop",
    "price": 1299.99,
    "formatted_price": "USD 1,299.99",
    "currency": "USD",
    "stock": 50,
    "is_in_stock": true,
    "is_active": true,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Product created successfully"
}
```

##### List Products (GET)
```bash
curl http://127.0.0.1:8000/api/v1/products
```

Response:
```json
{
  "data": [
    {
      "id": "uuid-here",
      "name": "Laptop",
      "price": 1299.99,
      "formatted_price": "USD 1,299.99",
      "stock": 50,
      "is_in_stock": true
    }
  ],
  "meta": {
    "page": 1,
    "per_page": 15
  }
}
```

---

## 💡 Examples

### Create a Product

```graphql
mutation {
  createProduct(input: {
    name: "MacBook Pro 16\""
    description: "Apple M3 Max, 64GB RAM, 2TB SSD"
    price: 3999.99
    currency: "USD"
    stock: 15
  }) {
    id
    name
    formattedPrice
    stock
    isInStock
    createdAt
  }
}
```

**Response:**
```json
{
  "data": {
    "createProduct": {
      "id": "9b0622b6-4469-4cfc-86c4-d3ae8c57ec2e",
      "name": "MacBook Pro 16\"",
      "formattedPrice": "USD 3999.99",
      "stock": 15,
      "isInStock": true,
      "createdAt": "2025-11-17 12:30:00"
    }
  }
}
```

### Query All Products

```graphql
query {
  products(page: 1, perPage: 10) {
    id
    name
    formattedPrice
    stock
    isInStock
  }
}
```

### Query Single Product

```graphql
query {
  product(id: "9b0622b6-4469-4cfc-86c4-d3ae8c57ec2e") {
    id
    name
    description
    price
    currency
    stock
    formattedPrice
    isInStock
    createdAt
    updatedAt
  }
}
```

### Update Product

```graphql
mutation {
  updateProduct(input: {
    id: "9b0622b6-4469-4cfc-86c4-d3ae8c57ec2e"
    name: "MacBook Pro 16\" - Updated"
    description: "Now with even more storage!"
    price: 4299.99
    currency: "USD"
  }) {
    id
    name
    formattedPrice
    updatedAt
  }
}
```

### Update Stock

```graphql
mutation {
  updateProductStock(
    id: "9b0622b6-4469-4cfc-86c4-d3ae8c57ec2e"
    stock: 50
  ) {
    id
    name
    stock
    isInStock
  }
}
```

### Delete Product

```graphql
mutation {
  deleteProduct(id: "9b0622b6-4469-4cfc-86c4-d3ae8c57ec2e")
}
```

---

## 🎯 Design Patterns & Data Flow

### 1. Domain-Driven Design (DDD)

**Aggregate Pattern**
- `Product` is the aggregate root
- Encapsulates business logic
- Enforces invariants
- Controls access to entities

**Value Objects**
- Immutable
- Self-validating
- Type-safe

**Domain Events**
- Decouple side effects
- Event-driven architecture
- Audit trail

### 2. CQRS (Command Query Responsibility Segregation)

**Commands** (Write)
- Express intent to change state
- Direct conversion from GraphQL Input
- Return DTOs
- Trigger domain events

**Queries** (Read)
- No side effects
- Optimized for reading
- Return DTOs

### 3. Data Flow Architecture

#### Write Operation Flow (Create Product Example)

##### GraphQL API Flow
```
1. GraphQL Mutation (CreateProductInput)
   ↓
2. ProductMutationResolver::createProduct()
   ↓
3. CreateProductCommand (from input)
   ↓
4. CreateProductHandler::handle()
   ↓
5. Product::create() (Domain Aggregate)
   ↓
6. ProductRepository::save()
   ↓
7. ProductModel (Eloquent/Database)
   ↓
8. ProductDTO (from Domain)
   ↓
9. ProductType (GraphQL Response)
```

##### REST API Flow
```
1. POST /api/v1/products (JSON body)
   ↓
2. CreateProductRequest::validated()
   ↓
3. ProductController::store()
   ↓
4. CreateProductCommand (from request)
   ↓
5. CreateProductHandler::handle()
   ↓
6. Product::create() (Domain Aggregate)
   ↓
7. ProductRepository::save()
   ↓
8. ProductModel (Eloquent/Database)
   ↓
9. ProductDTO (from Domain)
   ↓
10. ProductResource (JSON Response)
```

**Key Observations:**
- Steps 4-8 are **identical** for both APIs
- Same Commands, Handlers, Domain logic, Repository
- Only steps 1-3 (input) and 9-10 (output) differ
- True separation of concerns

#### Read Operation Flow

##### GraphQL API Flow
```
1. GraphQL Query (product/products)
   ↓
2. ProductQueryResolver
   ↓
3. GetProductByIdQuery / GetAllProductsQuery
   ↓
4. QueryHandler::handle()
   ↓
5. ProductRepository::find()
   ↓
6. ProductDTO
   ↓
7. ProductType (GraphQL Response)
```

##### REST API Flow
```
1. GET /api/v1/products/{id}
   ↓
2. ProductController::show()
   ↓
3. GetProductByIdQuery
   ↓
4. QueryHandler::handle()
   ↓
5. ProductRepository::find()
   ↓
6. ProductDTO
   ↓
7. ProductResource (JSON Response)
```

**Key Principle:** Commands replace input DTOs
- ✅ Input (GraphQL/REST) → Command (direct, clear)
- ❌ Input → DTO → Command (unnecessary duplication)

#### Object Responsibilities

| Object | Purpose | When Used |
|--------|---------|-----------|
| **GraphQL Input** | GraphQL API contract | GraphQL Mutations (write) |
| **REST Request** | REST API validation | REST POST/PUT requests |
| **Command** | Express write intent | Write operations (both APIs) |
| **Query** | Express read intent | Read operations (both APIs) |
| **ProductDTO** | Response data | Handler output only |
| **Domain Object** | Business logic | Core operations |
| **GraphQL Type** | GraphQL response | GraphQL responses |
| **REST Resource** | JSON API response | REST API responses |

**Why no CreateProductDTO/UpdateProductDTO?**
- Commands already serve the input purpose
- DTOs are only for output (responses)
- Simpler and more maintainable

### 4. Interface Layer Architecture

The **Interface Layer** provides multiple ways to interact with the same business logic:

#### Dual Interface Benefits

**Same Application Layer:**
```
GraphQL API + REST API
      ↓           ↓
   Same Commands, Queries, and Handlers
              ↓
      Same Domain Logic
```

**Advantages:**
- ✅ Business logic written once, exposed multiple ways
- ✅ Easy to add new interfaces (CLI, gRPC, WebSocket)
- ✅ Consistent behavior across all APIs
- ✅ Test business logic independently of API type
- ✅ Switch or migrate between API types without changing business logic

**When to use which?**
- **GraphQL**: Complex queries, mobile apps, flexible data fetching
- **REST**: Simple CRUD, traditional web apps, caching-friendly

### 5. Repository Pattern

**Benefits:**
- Abstracts data access
- Testable (mock repository)
- Swappable implementations
- Domain model independence

### 5. Event-Driven Architecture

**Domain Events:**
```php
Product::create() → ProductCreated event
  → ProductCreatedEventHandler
    → Logging
    → Notifications
    → Cache update
```

### 6. Dependency Injection

All dependencies injected via constructor:
```php
public function __construct(
    private ProductRepositoryInterface $repository
) {}
```

### 7. Testability

**Test without GraphQL:**
```php
// Direct command usage
$command = new CreateProductCommand(
    name: 'Test Product',
    price: 99.99,
    // ...
);

$result = $handler->handle($command);
```

**Flexibility - Same Command, Different Interface:**
```php
// GraphQL
$command = new CreateProductCommand(
    name: $input->name,
    // ...
);

// REST API (future)
$command = new CreateProductCommand(
    name: $request->input('name'),
    // ...
);

// CLI Command (future)
$command = new CreateProductCommand(
    name: $input->getArgument('name'),
    // ...
);
```

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Follow DDD principles
4. Add tests
5. Submit a pull request

---

## 📝 License

MIT License

---

## 🙏 Acknowledgments

- Domain-Driven Design by Eric Evans
- Clean Architecture by Robert C. Martin
- CQRS Pattern by Greg Young
- GraphQL specification

---

**Built with ❤️ using Laravel, DDD, GraphQL, and CQRS**
