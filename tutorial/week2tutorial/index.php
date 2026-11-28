<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
   
    <?php

require_once "functions.php";

$categories = ["Laptops", "Phones", "Accessories", "Audio"];

foreach ($categories as $category) {
    echo $category . "<br>";
}

$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];
echo $product["name"] . "<br>";
echo $product["price"] . "<br>";
echo $product["stock"] . "<br>";

$products = [
    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],

    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],

    ["id" => 103, "name" => "Laptop", "category" => "Electronics", "price" => 75000, "stock" => 5],

    ["id" => 104, "name" => "Keyboard", "category" => "Accessories", "price" => 1500, "stock" => 10],

    ["id" => 105, "name" => "Headphones", "category" => "Audio", "price" => 2500, "stock" => 8]
];
foreach ($products as $product) {
    echo "Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: " . formatPrice($product["price"]) . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";
    echo "<hr>";
}
$filteredProducts = array_filter($products, function($product) {
    return $product["price"] > 500;
});

foreach ($filteredProducts as $product) {
    echo $product["name"] . " - " . $product["price"] . "<br>";
}
$lowStockProducts = array_filter($products, function($product) {
    return $product["stock"] < 10;
});

foreach ($lowStockProducts as $product) {
    echo "Product: " . $product["name"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";
    echo "<hr>";
}
$productNames = array_map(function($product) {
    return $product["name"];
}, $products);

foreach ($productNames as $name) {
    echo $name . "<br>";
}
$productDisplay = array_map(function($product) {
    return $product["name"] . " - Rs. " . $product["price"];
}, $products);

foreach ($productDisplay as $display) {
    echo $display . "<br>";
}
$totalStockValue = array_reduce($products, function($total, $product) {
    return $total + ($product["price"] * $product["stock"]);
}, 0);

echo "Total Stock Value: Rs. " . $totalStockValue;
$inStockCount = array_reduce($products, function($count, $product) {
    if ($product["stock"] > 0) {
        return $count + 1;
    }

    return $count;
}, 0);

echo "Products in stock: " . $inStockCount;
$reversedProducts = array_reverse($products);

$cheapProducts = getProductsUnderPrice($products, 1000);

foreach ($cheapProducts as $product) {
    echo "Product: " . $product["name"] . "<br>";
    echo "Price: " . formatPrice($product["price"]) . "<br>";
    echo "<hr>";
}

?>

</body>
</html>
