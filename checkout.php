<?php
session_start();
include 'db.php';

$order_success = false;

if(isset($_POST['place_order'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    if(!empty($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $id => $item){

            $product_name = mysqli_real_escape_string($conn, $item['name']);
            $price = (float)$item['price'];
            $qty = (int)$item['qty'];
            $image = mysqli_real_escape_string($conn, $item['image']);

            mysqli_query($conn,"INSERT INTO orders
            (product_id, product_name, price, quantity, customer_name, phone, address, image)
            VALUES
            ('$id', '$product_name', '$price', '$qty', '$name', '$phone', '$address', '$image')");
        }

        unset($_SESSION['cart']);
        $order_success = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        body{
            background:#f5f5f5;
            font-family:Arial, sans-serif;
        }
        .checkout-box{
            max-width:500px;
            margin:60px auto;
            background:#fff;
            padding:30px;
            border-radius:12px;
            box-shadow:0 4px 15px rgba(0,0,0,0.08);
        }
        .success-box{
            max-width:500px;
            margin:80px auto;
            background:#fff;
            padding:40px 30px;
            border-radius:12px;
            box-shadow:0 4px 15px rgba(0,0,0,0.08);
            text-align:center;
        }
        .tick-mark{
            width:90px;
            height:90px;
            margin:0 auto 20px;
            border-radius:50%;
            background:#28a745;
            color:#fff;
            font-size:48px;
            line-height:90px;
            font-weight:bold;
        }
        .cod-badge{
            background:#111;
            color:#fff;
            padding:10px 15px;
            border-radius:8px;
            display:inline-block;
            margin-bottom:20px;
            font-size:14px;
        }
    </style>
</head>
<body>

<?php if($order_success){ ?>

    <div class="success-box">
        <div class="tick-mark">✓</div>
        <h2 class="text-success">Order Placed Successfully</h2>
        <p class="mb-2"><strong>Payment Method:</strong> Cash on Delivery</p>
        <p>Your order has been placed successfully.</p>
        <p>You will pay when the product is delivered.</p>

        <a href="index.php" class="btn btn-success mt-3">Continue Shopping</a>
    </div>

<?php } else { ?>

    <div class="checkout-box">
        <h2 class="mb-3">Checkout</h2>

        <div class="cod-badge">Cash on Delivery Only</div>

        <form method="POST">
            <input type="text" name="name" class="form-control mb-3" placeholder="Enter Your Name" required>
            <input type="text" name="phone" class="form-control mb-3" placeholder="Enter Phone Number" required>
            <textarea name="address" class="form-control mb-3" placeholder="Enter Full Address" rows="4" required></textarea>

            <button type="submit" name="place_order" class="btn btn-dark w-100">
                Place Order
            </button>
        </form>
    </div>

<?php } ?>

</body>
</html>