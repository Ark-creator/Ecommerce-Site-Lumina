<?php



include ('db_connection.php');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare the SQL statement to include productimages and calculate total price
$stmt = $conn->prepare("
    SELECT it.itemID, it.CategoryID, it.ItemName, it.Description, it.Price, it.stock_quantity, ci.quantity, pi.imageURL, ci.Cart_Item_ID
    FROM items it
    JOIN cart_items ci ON it.itemID = ci.itemID
    JOIN Cart c ON ci.CartID = c.CartID
    JOIN productimages pi ON it.itemID = pi.itemID
    WHERE c.clientid = ?
    GROUP BY it.itemID");

$stmt->bind_param("i", $clientID);
$stmt->execute();
$result = $stmt->get_result();

$totalPrice = 0; // Initialize total price

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Calculate the total price for each item (price * quantity)
        $itemTotal = $row["Price"] * $row["quantity"];
        $totalPrice += $itemTotal; // Add to total price
        
        echo "<div class='itemcart'>";
        echo "<img src='" . $row["imageURL"] . "' alt='" . $row["ItemName"] . "' style='width:100px;'><br>"; // Adjust image size as needed
        echo "Item Name: " . $row["ItemName"] . "<br>Price: P" . $row["Price"] . "<br>Quantity in Cart: " . $row["quantity"] . "<br>Total: P" . $itemTotal . "<br>";
        // Buy Now Button
      
       
        echo "<form action='remove_from_cart.php' method='post'>";
        echo "<input type='hidden' name='Cart_Item_ID' value='" . $row['Cart_Item_ID'] . "'>";
        echo "<input type='submit' value='Remove from Cart'>";
        echo "</form>";

        echo "</div>";
        echo "</div>";
    }
    // Display total price
    echo "<strong>Total Price: P" . $totalPrice . "</strong>";
    echo "<button onclick=\"location.href='checkout.php'\" class=\"buyNowButton\">Buy Now</button>";
  } else {
    echo "No items in cart";
}

$stmt->close();
$conn->close();
?>

