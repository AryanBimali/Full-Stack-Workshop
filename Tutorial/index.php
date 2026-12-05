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

		echo "<h2>Exercise 1</h2>";
	 	$categories = ["Laptops", "Phones", "Accessories", "Audio"];

	 	echo  "<ul>";	 
	 	foreach ($categories as $category) {
	 		echo "<li>$category</li>";
	 	}
	 	echo "</ul>";


	 	echo "<h2>Exercise 2</h2>";
	 	$product = [ "name" => "Wireless Mouse", "price" => 850, "stock" => 12 ];

	 	echo  "<ul>";	 
	 	echo"<li>{$product["name"]}</li>";
	 	echo"<li>{$product["price"]}</li>";
	 	echo"<li>{$product["stock"]}</li>";
	 	echo "</ul>";


	 	# echo "<h2>Exercise 3</h2>";
	 	$products = [ ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
	 				["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories","price"=>350, "stock"=>25],
	 				["id"=>103, "name"=>"Keyboard", "category"=>"Accessories","price"=>950, "stock"=>18],
	 				["id"=>104, "name"=>"Monitor", "category"=>"Accessories","price"=>2000, "stock"=>3],
	 				["id"=>105, "name"=>"Headphone", "category"=>"Accessories","price"=>500, "stock"=>8] ];


	 	echo "<h2>Exercise 4</h2>";
	 	echo  "<ul>";	 
	 	foreach ($products as $product) {
	 		echo "<li>Id: {$product["id"]} Name: {$product["name"]} Category: {$product["category"]} Price: {$product["price"]} Stock: {$product["stock"]} </li>";
	 	}
	 	echo "</ul>";


		echo "<h2>Exercise 5</h2>";
		$filteredProducts = array_filter($products, fn($product) => $product["price"] > 500);
		echo "<ul>";
		foreach ($filteredProducts as $product) {
    	echo "<li>{$product["name"]} - Rs. {$product["price"]}</li>";
		}
		echo "</ul>";


		echo "<h2>Exercise 6</h2>";
		$lowStockProducts = array_filter($products, fn($product) => $product["stock"] < 10);
		echo "<ul>";
		foreach ($lowStockProducts as $product) {
    	echo "<li>{$product["name"]} - Stock : {$product["stock"]}</li>";
		}
		echo "</ul>";


		echo "<h2>Exercise 7</h2>";
		$productNames = array_map(fn($product) => $product["name"], $products);
		echo "<ul>";
		foreach ($productNames as $name) {
    	echo "<li>$name</li>";
		}
		echo "</ul>";


		echo "<h2>Exercise 8</h2>";
		$productDetails = array_map(fn($product) => $product["name"] . " - Rs. " . $product["price"], $products);
		echo "<ul>";
		foreach ($productDetails as $details) {
    	echo "<li>$details</li>";
		}
		echo "</ul>";


		echo "<h2>Exercise 9</h2>";
		$totalValue = array_reduce($products, fn($total, $product) => $total + ($product["price"] * $product["stock"]), 0);
		echo "Total Stock Value: Rs. $totalValue";
		echo "<br>";


		echo "<h2>Exercise 10</h2>";
		$availableProducts = array_reduce($products, fn($count, $product) => $product["stock"] > 0 ? $count + 1 : $count, 0);
		echo "Available Products: $availableProducts";
		echo "<br>";


		echo "<h2>Exercise 11</h2>";
		$reversedProducts = array_reverse($products);
		echo "<ul>";
		foreach ($reversedProducts as $product) {
    	echo "<li>{$product["name"]} - Rs. {$product["price"]}</li>";
		}
		echo "</ul>";


		echo "<h2>Exercise 12</h2>";
		foreach ($products as $product) {
    	echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
		}


		echo "<h2>Exercise 13</h2>";
		$cheapProducts = getProductsUnderPrice($products, 1000);
		foreach ($cheapProducts as $product) {
    	echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
		}

	?> 
</body> 
</html>