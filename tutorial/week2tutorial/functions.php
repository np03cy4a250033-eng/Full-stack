<?php

function formatPrice($price)
{
    return "Rs. " . $price;
}

function getProductsUnderPrice($products, $maxPrice)
{
    return array_filter($products, function($product) use ($maxPrice) {
        return $product["price"] <= $maxPrice;
    });
}