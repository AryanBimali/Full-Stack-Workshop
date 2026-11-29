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

	?> 
</body> 
</html>