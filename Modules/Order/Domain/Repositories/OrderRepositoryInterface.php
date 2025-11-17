<?php

namespace Modules\Order\Domain\Repositories;

use Modules\Order\Domain\Aggregates\Order;
use Modules\Order\Domain\ValueObjects\CustomerId;
use Modules\Order\Domain\ValueObjects\OrderId;
use Modules\Order\Domain\ValueObjects\OrderNumber;

interface OrderRepositoryInterface
{
    public function save(Order $order): void;
    
    public function findById(OrderId $id): ?Order;
    
    public function findByOrderNumber(OrderNumber $orderNumber): ?Order;
    
    public function findByCustomerId(CustomerId $customerId): array;
    
    public function delete(OrderId $id): void;
    
    public function nextIdentity(): OrderId;
}
