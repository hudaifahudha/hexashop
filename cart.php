<?php
session_start();

/* ADD TO CART */
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = (float)$_POST['price'];
    $qty = (int)$_POST['qty'];
    $image = $_POST['image'];

    if ($qty < 1) {
        $qty = 1;
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price,
            'qty' => $qty,
            'image' => $image
        ];
    }

    header("Location: cart.php");
    exit();
}

/* REMOVE ITEM */
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        body{
            background:#f5f5f5;
            padding:25px;
            font-family:Arial,sans-serif;
        }
        .cart-box{
            background:#fff;
            padding:25px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }
        .table img{
            width:80px;
            height:80px;
            object-fit:cover;
            border-radius:8px;
        }
    </style>
</head>
<body>

<div class="cart-box">
    <h1 class="mb-4">Your Cart</h1>

    <table class="table table-bordered text-center align-middle">
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Action</th>
        </tr>

        <?php
        $total = 0;

        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $id => $item) {
                $sub = (float)$item['price'] * (int)$item['qty'];
                $total += $sub;
        ?>
        <tr>
            <td>
                <?php if (!empty($item['image'])) { ?>
                    <img src="<?php echo $item['image']; ?>" alt="">
                <?php } ?>
            </td>
            <td><?php echo $item['name']; ?></td>
            <td><?php echo $item['price']; ?></td>
            <td><?php echo $item['qty']; ?></td>
            <td><?php echo $sub; ?></td>
            <td>
                <a href="cart.php?remove=<?php echo $id; ?>" class="btn btn-danger btn-sm">Remove</a>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="6">Cart is empty</td>
        </tr>
        <?php } ?>

        <tr>
            <td colspan="4"><b>Total</b></td>
            <td colspan="2"><b><?php echo $total; ?></b></td>
        </tr>
    </table>

    <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
</div>
<div style="padding:15px 20px; text-align:right;">
    <a href="index.php" class="btn btn-dark">
        ⬅ Back to Home
    </a>
</div>

</body>
</html>