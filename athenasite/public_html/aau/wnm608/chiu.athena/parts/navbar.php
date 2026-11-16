<?php

include_once "lib/php/functions.php";
$cartCount = makeCartBadge();

?>

	<header class="navbar">
		<div class="container display-flex">
			<div class="flex-none">
				<h1>HYGGE</h1>
			</div>
			<div class="flex-stretch"></div>
			<nav class="nav nav-flex flex-none">
				<ul>
					<li><a href="index.php">Home</a></li>
					<li><a href="product_list.php">Shop</a></li>
					<li><a href="about.php">About</a></li>
					<li><a href="contact.php">Contact</a></li>
					<li><a href="product_cart.php">
						<span>Cart</span>
						<span><?= $cartCount === "" ? "" : "($cartCount)" ?></span>
					</a></li>
				</ul>
			</nav>
		</div>
	</header>
