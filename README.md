# Laravel DDD with CQRS & Modular Architecture

Clean Architecture implementation using DDD, CQRS (Laravel Tactician), GraphQL, and REST APIs in a modular Laravel application.

## 🎯 Quick Overview

- **Architecture**: Domain-Driven Design with layered architecture
- **CQRS Pattern**: Laravel Tactician CommandBus (80% dependency reduction)
- **APIs**: GraphQL (GraphQLite) & REST (both use CommandBus)
- **Modules**: Product, Order (independently deployable)
- **Tech Stack**: Laravel 10, PHP 8.2, MySQL, GraphQL

## 🏗️ Architecture Overview

### CommandBus Pattern (Laravel Tactician)

Both GraphQL Resolvers and REST Controllers use `CommandBusInterface` for consistent command/query dispatching:

```php
// GraphQL Resolver
class ProductMutationResolver {
    public function __construct(private CommandBusInterface $commandBus) {}
    
    public function createProduct(array $args): ProductDTO {
        $command = new CreateProductCommand(...);
        return $this->commandBus->dispatch($command);
    }
}

// REST Controller (same pattern)
class ProductController {
    public function __construct(private CommandBusInterface $commandBus) {}
    
    public function store(CreateProductRequest $request) {
        $command = new CreateProductCommand(...);
        $dto = $this->commandBus->dispatch($command);
        return new ProductResource($dto);
    }
}
```

**Impact**: Reduced from 20 handler dependencies to 4 CommandBus dependencies across all APIs (80% reduction).

## 📂 Module Structure

```
Modules/Product/
├── Domain/                         # Business logic, no dependencies
│   ├── Aggregates/Product.php      # Aggregate Root with invariants
│   ├── ValueObjects/               # ProductId, ProductName, Money
│   ├── Events/                     # ProductCreated, ProductUpdated
│   └── Repositories/               # Interface only
│
├── Application/                    # CQRS handlers
│   ├── Commands/                   # Write operations
│   ├── CommandHandlers/            # Process commands
│   ├── Queries/                    # Read operations
│   ├── QueryHandlers/              # Process queries
│   └── DTOs/ProductDTO.php         # Data transfer
│
├── Infrastructure/                 # Technical implementation
│   ├── Models/ProductModel.php     # Eloquent ORM
│   ├── Repositories/               # Repository implementation
│   └── EventHandlers/              # Side effects
│
├── Interface/                      # API Layer
│   ├── GraphQL/
│   │   ├── Types/ProductType.php
│   │   ├── Inputs/                 # CreateProductInput, etc.
│   │   └── Resolvers/              # Uses CommandBus
│   └── API/
│       ├── Controllers/ProductController.php  # Uses CommandBus
│       ├── Requests/               # Validation
│       └── Resources/              # JSON formatting
│
└── Providers/ProductServiceProvider.php  # Registers Tactician handlers
```

## 🎨 Layer Responsibilities

### Domain Layer
- **Aggregates**: Business logic and invariants (e.g., `Product::create()`)
- **Value Objects**: Immutable, self-validating (ProductName, Money)
- **Events**: Domain events for side effects
- **Repository Interfaces**: Abstract persistence

### Application Layer (CQRS)
- **Commands**: Write operations (CreateProduct, UpdateStock)
- **Queries**: Read operations (GetProductById, GetAllProducts)
- **Handlers**: Process commands/queries, registered with Tactician
- **DTOs**: Data transfer without business logic

### Infrastructure Layer
- **Eloquent Models**: Database mapping
- **Repository Implementation**: Persistence details
- **Event Handlers**: React to domain events

### Interface Layer
- **GraphQL Resolvers**: Query/Mutation endpoints
- **REST Controllers**: HTTP endpoints
- **Both use CommandBus**: Single dependency pattern

## 🔄 Request Flow

```php
// 1. API Request (GraphQL or REST)
$command = new CreateProductCommand($name, $price, $stock);

// 2. Dispatch via CommandBus
$productDTO = $this->commandBus->dispatch($command);

// 3. Handler executes business logic
class CreateProductHandler {
    public function handle(CreateProductCommand $command): ProductDTO {
        $product = Product::create(...);  // Domain logic with invariants
        $this->repository->save($product);
        return ProductDTO::fromAggregate($product);
    }
}

// 4. Response returned to client
```

## 💡 Key Code Examples

### Domain Aggregate

```php
class Product {
    private function __construct(
        private ProductId $id,
        private ProductName $name,
        private Money $price,
        private int $stock
    ) {}
    
    public static function create(...): self {
        $product = new self(...);
        $product->recordEvent(new ProductCreated(...));
        return $product;
    }
    
    public function updateStock(int $newStock): void {
        if ($newStock < 0) {
            throw new InvalidStockException();
        }
        $this->stock = $newStock;
        $this->recordEvent(new ProductUpdated(...));
    }
}
```

### Command & Handler

```php
// Command (immutable DTO)
readonly class CreateProductCommand {
    public function __construct(
        public string $name,
        public float $price,
        public int $stock
    ) {}
}

// Handler (registered in ServiceProvider)
class CreateProductHandler {
    public function __construct(
        private ProductRepositoryInterface $repository
    ) {}
    
    public function handle(CreateProductCommand $command): ProductDTO {
        $product = Product::create(
            ProductId::generate(),
            ProductName::fromString($command->name),
            Money::fromFloat($command->price, 'USD'),
            $command->stock
        );
        
        $this->repository->save($product);
        return ProductDTO::fromAggregate($product);
    }
}
```

### ServiceProvider Registration

```php
class ProductServiceProvider extends ServiceProvider {
    public function register(): void {
        // Register handlers with Tactician
        $this->app->singleton(CreateProductHandler::class);
        $this->app->singleton(GetProductByIdHandler::class);
        $this->app->singleton(UpdateStockHandler::class);
        
        // CommandBus automatically routes to handlers
        // Both GraphQL and REST use same handlers
    }
}
```

## 🚀 Getting Started

### Installation

```bash
# Clone and install
git clone <repo-url>
composer install
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate
php artisan db:seed

# Start server
php artisan serve
```

### Access Points
- Application: `http://localhost:8000`
- GraphiQL Playground: `http://localhost:8000/graphiql`
- REST API: `http://localhost:8000/api/v1`

## 📡 API Documentation

### GraphQL API

**Endpoint:** `/graphql` | **Playground:** `/graphiql`

```graphql
# Query products
query {
  products(page: 1, perPage: 10) {
    id name price stock
  }
}

# Create product
mutation {
  createProduct(input: {
    name: "Laptop"
    price: 1500.00
    stock: 10
  }) {
    id name price
  }
}

# Update stock
mutation {
  updateStock(id: "uuid", stock: 20) {
    id stock
  }
}
```

### REST API

**Base URL:** `/api/v1`

```bash
# Get products
GET /products?page=1&per_page=10

# Create product
POST /products
{
  "name": "Laptop",
  "price": 1500.00,
  "stock": 10
}

# Get single product
GET /products/{id}

# Update stock
PATCH /products/{id}/stock
{
  "stock": 20
}

# Delete product
DELETE /products/{id}
```

### Orders API

```bash
# Get customer orders
GET /orders/customer/{customerId}

# Create order
POST /orders
{
  "customerId": "uuid",
  "items": [{"productId": "uuid", "quantity": 2}]
}

# Update status
PATCH /orders/{id}/status
{"status": "confirmed"}

# Order actions
POST /orders/{id}/confirm
POST /orders/{id}/ship
POST /orders/{id}/cancel
```

## 🧪 Testing

```bash
php artisan test
```

## 📚 Additional Resources

### Project Structure
- **Modules**: Independent bounded contexts (Product, Order)
- **Shared Kernel**: Common utilities in `app/`
- **Configuration**: Module-specific configs in `Modules/{Module}/Config/`

### Design Patterns Used
- **DDD**: Aggregates, Value Objects, Domain Events
- **CQRS**: Separate read/write models
- **Repository Pattern**: Abstract data access
- **Event Sourcing**: Domain events for side effects
- **Decorator Pattern**: GraphQL types wrap DTOs

### Key Benefits
- **Modularity**: Modules can be deployed independently
- **Testability**: Domain logic isolated from infrastructure
- **Consistency**: Same CommandBus pattern across both APIs
- **Maintainability**: Clear separation of concerns
- **Scalability**: CQRS enables separate read/write optimization

## 📄 License

MIT
