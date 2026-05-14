<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍕 Pizza Ordering System - Student Template</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #FF6B6B 0%, #FFA500 50%, #FFD700 100%); min-height: 100vh; padding: 40px 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        header { text-align: center; color: white; margin-bottom: 40px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        h1 { font-size: 3.5em; margin-bottom: 10px; text-transform: uppercase; }
        .card { background: white; border-radius: 20px; padding: 35px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); border: 3px solid #FF6B6B; margin-bottom: 30px; }
        .card h2 { color: #FF6B6B; border-bottom: 3px solid #FFA500; padding-bottom: 10px; margin-bottom: 20px; }
        .content { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .full-width { grid-column: 1 / -1; }
        .form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 15px; }
        input[type="text"], input[type="number"] { padding: 12px; border: 2px solid #FF6B6B; border-radius: 10px; }
        .radio-group, .checkbox-group { display: flex; flex-direction: column; gap: 10px; }
        .radio-item, .checkbox-item { display: flex; align-items: center; padding: 10px; border-radius: 8px; cursor: pointer; transition: background-color 0.3s;}
        .radio-item:hover, .checkbox-item:hover { background-color: #fff5f5; }
        .radio-item input, .checkbox-item input { margin-right: 10px; width: 18px; height: 18px; accent-color: #FF6B6B; cursor: pointer;}
        .radio-item label, .checkbox-item label { cursor: pointer; flex: 1; display: flex; justify-content: space-between; }
        .price { color: #FFA500; font-weight: 700; }
        button { padding: 15px; background: linear-gradient(135deg, #FF6B6B, #FFA500); color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; width: 100%; text-transform: uppercase; font-size: 1.1em;}
        .summary-item { display: flex; justify-content: space-between; padding: 10px; background: #fff5f5; border-radius: 8px; margin-bottom: 10px; border-left: 4px solid #FFA500; }
        .total { font-weight: bold; color: white; font-size: 1.5em; background: linear-gradient(135deg, #FF6B6B, #FFA500); padding: 20px; border-radius: 10px; text-align: center; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; }
        .menu-item { background: #FFF5E6; padding: 15px; border-radius: 12px; border: 2px solid #FFA500; text-align: center; }
        .menu-item-name { font-weight: bold; color: #FF6B6B; margin-bottom: 5px; }
        .order-counter { background: linear-gradient(135deg, #FF6B6B, #FFA500); color: white; }
        .order-item { background: rgba(255,255,255,0.2); padding: 10px; border-radius: 8px; margin-bottom: 5px; font-weight: 500; }
        .section-title { color: #FF6B6B; margin: 20px 0 10px; text-transform: uppercase; grid-column: 1 / -1; font-size: 1.2em;}
    </style>
</head>
<body>

    <?php
        // Pre-defined Associative Arrays for the Menu
        $pizzaMenu = [
            "Cheese" => 150,
            "Margherita" => 160,
            "Veggie" => 170,
            "Pepperoni" => 180,
            "Four Cheese" => 190,
            "Hawaiian" => 200,
            "BBQ Chicken" => 220,
            "Meat Lovers" => 250
        ];

        $toppingsMenu = [
            "Onions" => 15,
            "Green Peppers" => 15,
            "Mushroom" => 20,
            "Jalapenos" => 20,
            "Olives" => 25,
            "Pineapple" => 25,
            "Extra Cheese" => 30,
            "Sausage" => 35,
            "Bacon" => 40
        ];
        
        // TODO: 1. Define your computePizzaTotal Function here
        function computePizzaTotal($basePizzaPrice, $totalToppingsPrice, $quantity) {
            return ($basePizzaPrice + $totalToppingsPrice) * $quantity;
        }
    ?>

    <div class="container">
        <header>
            <h1><span>🍕</span> Pizza Bites Express</h1>
            <p>Laboratory Exercise: PHP Control Structures & Functions</p>
        </header>

        <div class="content">
            <div class="card">
                <h2>🛒 Order Now</h2>
                <form method="post">
                    <div class="form-group">
                        <label>Customer Name</label>
                        <input type="text" name="customer" required>
                    </div>

                    <div class="form-group">
                        <label>Select Your Pizza</label>
                        <div class="radio-group">
                            <?php foreach ($pizzaMenu as $pizzaName => $price): ?>
                                <div class="radio-item">
                                    <input type="radio" name="pizza" value="<?php echo $pizzaName; ?>" id="pizza_<?php echo str_replace(' ', '_', $pizzaName); ?>" required>
                                    <label for="pizza_<?php echo str_replace(' ', '_', $pizzaName); ?>">
                                        <span><?php echo $pizzaName; ?></span>
                                        <span class="price">₱<?php echo number_format($price, 2); ?></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Add Toppings</label>
                        <div class="checkbox-group">
                            <?php foreach ($toppingsMenu as $toppingName => $price): ?>
                                <div class="checkbox-item">
                                    <input type="checkbox" name="toppings[]" value="<?php echo $toppingName; ?>" id="topping_<?php echo str_replace(' ', '_', $toppingName); ?>">
                                    <label for="topping_<?php echo str_replace(' ', '_', $toppingName); ?>">
                                        <span><?php echo $toppingName; ?></span>
                                        <span class="price">+₱<?php echo number_format($price, 2); ?></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="qty" min="1" value="1" required>
                    </div>

                    <button type="submit" name="order">✅ Place Order</button>
                </form>
            </div>

            <div class="card">
                <h2>🧾 Order Summary</h2>
                <?php
                    if (isset($_POST['order'])) {
                        // TODO: 4. Capture Form Data
                        $customer = $_POST['customer'];
                        $selectedPizza = $_POST['pizza'];
                        $quantity = (int)$_POST['qty'];
                        $selectedToppings = isset($_POST['toppings']) ? $_POST['toppings'] : [];

                        // TODO: 5. Call function and calculate Grand Total
                        $pizzaCost = $pizzaMenu[$selectedPizza];
                        $toppingsCost = 0;
                        
                        // Calculate total toppings cost
                        foreach ($selectedToppings as $topping) {
                            if (isset($toppingsMenu[$topping])) {
                                $toppingsCost += $toppingsMenu[$topping];
                            }
                        }

                        $grandTotal = computePizzaTotal($pizzaCost, $toppingsCost, $quantity);

                        // TODO: 6. Display Results
                        echo "<div class='summary-item'><span>Customer:</span> <strong>$customer</strong></div>";
                        echo "<div class='summary-item'><span>Pizza:</span> <span>$selectedPizza (₱" . number_format($pizzaCost, 2) . ")</span></div>";
                        
                        if (!empty($selectedToppings)) {
                            echo "<div class='summary-item'><span>Toppings:</span> <span>" . implode(', ', $selectedToppings) . " (+₱" . number_format($toppingsCost, 2) . ")</span></div>";
                        } else {
                            echo "<div class='summary-item'><span>Toppings:</span> <span>None</span></div>";
                        }
                        
                        echo "<div class='summary-item'><span>Quantity:</span> <span>$quantity</span></div>";
                        echo "<div class='total'>Grand Total: ₱" . number_format($grandTotal, 2) . "</div>";

                    } else {
                        echo "<p style='text-align: center; color: #999;'>Place an order to see summary</p>";
                    }
                ?>
            </div>

            <div class="card full-width">
                <h2>📋 Menu Price List</h2>
                <div class="section-title">Pizzas</div>
                <div class="menu-grid">
                    <?php foreach ($pizzaMenu as $pizzaName => $price): ?>
                        <div class="menu-item">
                            <div class="menu-item-name"><?php echo $pizzaName; ?></div>
                            <div class="price">₱<?php echo number_format($price, 2); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="section-title">Toppings</div>
                <div class="menu-grid">
                    <?php foreach ($toppingsMenu as $toppingName => $price): ?>
                        <div class="menu-item" style="border-color: #FF6B6B; background: #fff5f5;">
                            <div class="menu-item-name"><?php echo $toppingName; ?></div>
                            <div class="price">+₱<?php echo number_format($price, 2); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card full-width order-counter">
                <h2>⏱ Order Counter</h2>
                <?php
                    if (isset($_POST['order'])) {
                        // TODO: 8. Use a FOR loop to display the order line based on Quantity
                        $quantity = (int)$_POST['qty'];
                        $selectedPizza = htmlspecialchars($_POST['pizza']);
                        
                        for ($i = 1; $i <= $quantity; $i++) {
                            echo "<div class='order-item'>👨‍🍳 Preparing $selectedPizza - Pizza #$i of $quantity...</div>";
                        }
                        echo "<div class='order-item' style='margin-top: 10px; font-weight: bold;'>🎉 All $quantity pizzas are in the oven!</div>";
                    } else {
                        echo "<p style='text-align: center; color: rgba(255,255,255,0.8);'>Awaiting orders...</p>";
                    }
                ?>
            </div>
        </div>
    </div>
</body>
</html>