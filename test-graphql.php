<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing Product Module GraphQL Integration\n";
echo "==========================================\n\n";

// Check if Product module is enabled
$modules = app('modules');
$product = $modules->find('Product');

if ($product) {
    echo "✓ Product module found\n";
    echo "  Status: " . ($product->isEnabled() ? 'Enabled' : 'Disabled') . "\n";
    echo "  Path: " . $product->getPath() . "\n\n";
} else {
    echo "✗ Product module NOT found\n\n";
}

// Check if service provider is loaded
echo "Checking Service Provider:\n";
try {
    $repository = app(\Modules\Product\Domain\Repositories\ProductRepositoryInterface::class);
    echo "✓ ProductRepositoryInterface is bound\n";
    echo "  Implementation: " . get_class($repository) . "\n\n";
} catch (\Exception $e) {
    echo "✗ ProductRepositoryInterface NOT bound\n";
    echo "  Error: " . $e->getMessage() . "\n\n";
}

// Check if handlers are registered
echo "Checking Handlers:\n";
$handlers = [
    'CreateProductHandler' => \Modules\Product\Application\Handlers\CreateProductHandler::class,
    'GetProductByIdHandler' => \Modules\Product\Application\Handlers\GetProductByIdHandler::class,
];

foreach ($handlers as $name => $class) {
    try {
        $handler = app($class);
        echo "✓ $name is registered\n";
    } catch (\Exception $e) {
        echo "✗ $name NOT registered: " . $e->getMessage() . "\n";
    }
}

echo "\n";

// Check if GraphQL resolvers exist
echo "Checking GraphQL Resolvers:\n";
$resolvers = [
    'ProductQueryResolver' => \Modules\Product\GraphQL\Resolvers\ProductQueryResolver::class,
    'ProductMutationResolver' => \Modules\Product\GraphQL\Resolvers\ProductMutationResolver::class,
];

foreach ($resolvers as $name => $class) {
    if (class_exists($class)) {
        echo "✓ $name class exists\n";
        $reflection = new \ReflectionClass($class);
        $methods = $reflection->getMethods(\ReflectionMethod::IS_PUBLIC);
        echo "  Methods: ";
        foreach ($methods as $method) {
            if ($method->class === $class) {
                echo $method->name . "() ";
            }
        }
        echo "\n";
    } else {
        echo "✗ $name class NOT found\n";
    }
}

echo "\nDone!\n";
