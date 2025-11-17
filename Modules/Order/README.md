# Order Module

Order Management Module implementing DDD + CQRS + Event Sourcing

## Domain Model

### Aggregate Root
- **Order**: Main aggregate root containing order information and items

### Entities
- **OrderItem**: Product line item in an order

### Value Objects
- **OrderId**: UUID identifier
- **OrderNumber**: Formatted order number (ORD-YYYYMMDD-XXXX)
- **OrderStatus**: Enum (pending, confirmed, processing, shipped, delivered, cancelled, refunded)
- **CustomerId**: Customer identifier
- **ShippingAddress**: Complete shipping address

### Domain Events
- **OrderCreated**: When new order is placed
- **OrderStatusChanged**: When order status changes
- **OrderCancelled**: When order is cancelled
- **OrderItemAdded**: When item added to order
- **OrderItemRemoved**: When item removed from order

## Business Rules

### Order Lifecycle
```
PENDING → CONFIRMED → PROCESSING → SHIPPED → DELIVERED
    ↓          ↓            ↓
CANCELLED  CANCELLED   CANCELLED

DELIVERED → REFUNDED
```

### Constraints
- Order must have at least one item
- Cannot modify items after order is shipped
- Cannot cancel order after it's shipped
- Can only refund delivered orders
- Stock quantity must be positive

## API Operations

### Commands (Write)
- `CreateOrderCommand`: Create new order
- `UpdateOrderStatusCommand`: Change order status
- `AddOrderItemCommand`: Add item to order
- `RemoveOrderItemCommand`: Remove item from order
- `UpdateShippingAddressCommand`: Update shipping address

### Queries (Read)
- `GetOrderByIdQuery`: Get single order
- `GetOrdersByCustomerQuery`: Get all orders for customer

## Usage Example

```php
// Create order
$command = new CreateOrderCommand(
    customerId: 'customer-uuid',
    items: [
        [
            'product_id' => 'product-uuid',
            'product_name' => 'Laptop',
            'price' => 1299.99,
            'currency' => 'USD',
            'quantity' => 1
        ]
    ],
    street: '123 Main St',
    city: 'New York',
    state: 'NY',
    zipCode: '10001',
    country: 'USA'
);

$order = $handler->handle($command);
```
