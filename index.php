
<?php
$orderAmount = "";
$discount = 0;
$gst = 0;
$finalAmount = 0;
$error = "";

if (isset($_POST['calculate'])) {

    $orderAmount = $_POST['order_amount'];

    if (!is_numeric($orderAmount) || $orderAmount <= 0) {
        $error = "Please enter a valid order amount.";
    } else {

        $orderAmount = (float) $orderAmount;

        // Calculate 10% Discount
        $discount = $orderAmount * 10 / 100;

        // Amount after discount
        $amountAfterDiscount = $orderAmount - $discount;

        // Calculate 18% GST
        $gst = $amountAfterDiscount * 18 / 100;

        // Final Amount
        $finalAmount = $amountAfterDiscount + $gst;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Amount Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Order Amount Calculator</h1>

    <form method="POST">

        <label>Enter Order Amount:</label>

        <input type="number"
               name="order_amount"
               placeholder="Enter amount"
               step="0.01"
               min="0.01"
               value="<?php echo htmlspecialchars((string)$orderAmount); ?>"
               required>

        <button type="submit" name="calculate">
            Calculate Amount
        </button>

    </form>

    <?php if ($error != "") { ?>

        <p class="error">
            <?php echo $error; ?>
        </p>

    <?php } elseif (isset($_POST['calculate'])) { ?>

        <div class="result">

            <h2>Order Summary</h2>

            <p>Order Amount:
                ₹<?php echo number_format($orderAmount, 2); ?>
            </p>

            <p>Discount (10%):
                ₹<?php echo number_format($discount, 2); ?>
            </p>

            <p>GST (18%):
                ₹<?php echo number_format($gst, 2); ?>
            </p>

            <h3>Final Payable Amount:
                ₹<?php echo number_format($finalAmount, 2); ?>
            </h3>

        </div>

    <?php } ?>

</div>

</body>
</html>
