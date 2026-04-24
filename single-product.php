<?php
session_start();
include 'db.php';

if(!isset($_GET['id']) || empty($_GET['id'])){
    die("Product not found");
}

$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);

if(!$product){
    die("Product not found");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Single Product</title>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/font-awesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-hexashop.css">

    <style>
        .cart-box{
            margin-top:25px;
            padding:20px;
            border:1px solid #eee;
            border-radius:14px;
            background:#fafafa;
            box-shadow:0 4px 12px rgba(0,0,0,0.06);
        }

        .price-row{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:18px;
        }

        .total-label{
            font-size:18px;
            font-weight:600;
            color:#333;
        }

        .total-price{
            font-size:24px;
            font-weight:700;
            color:#111;
        }

        .cart-controls{
            display:flex;
            gap:15px;
            align-items:center;
            flex-wrap:wrap;
        }

        .qty-control{
            display:flex;
            align-items:center;
            border:1px solid #ddd;
            border-radius:10px;
            overflow:hidden;
            background:#fff;
        }

        .qty-control button{
            width:42px;
            height:44px;
            border:none;
            background:#f1f1f1;
            font-size:20px;
            font-weight:bold;
            cursor:pointer;
        }

        .qty-control input{
            width:55px;
            height:44px;
            border:none;
            text-align:center;
            font-size:16px;
            font-weight:600;
        }

        .cart-btn{
            background:#111;
            color:#fff;
            border:none;
            padding:12px 24px;
            border-radius:10px;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:0.3s;
        }

        .cart-btn:hover{
            background:#2563eb;
        }

        .success-msg{
            margin-top:15px;
            background:#22c55e;
            color:#fff;
            padding:10px;
            border-radius:8px;
            text-align:center;
            display:none;
            font-weight:600;
        }

        .home-btn{
            margin:20px 0;
        }

        .product-img{
            width:100%;
            border-radius:12px;
            object-fit:cover;
        }
    </style>
</head>
<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 25px;
    border-bottom:1px solid #eee;
    background:#fff;
">

    <a href="cart.php" style="
        text-decoration:none;
        font-weight:600;
        color:#000;
    ">
        🛒 Cart (<span id="cart-count">
        <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
        </span>)
    </a>

</div>
<body>

<section class="section" id="product">
    <div class="container">

        <div class="home-btn">
            <a href="index.php" class="btn btn-dark">⬅ Back to Home</a>
        </div>

        <div class="row">

            <div class="col-lg-8">
                <div class="left-images">
                    <img src="<?php echo $product['image']; ?>" class="product-img" alt="">

                    <?php if(!empty($product['image2'])){ ?>
                        <img src="<?php echo $product['image2']; ?>" class="product-img mt-3" alt="">
                    <?php } ?>

                    <?php if(!empty($product['image3'])){ ?>
                        <img src="<?php echo $product['image3']; ?>" class="product-img mt-3" alt="">
                    <?php } ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?php echo $product['name']; ?></h4>
                    <span class="price">₹<?php echo $product['price']; ?></span>

                    <ul class="stars">
                        <li><i class="fa fa-star"></i></li>
                        <li><i class="fa fa-star"></i></li>
                        <li><i class="fa fa-star"></i></li>
                        <li><i class="fa fa-star"></i></li>
                        <li><i class="fa fa-star"></i></li>
                    </ul>

                    <span>
                        <?php echo !empty($product['description']) ? $product['description'] : "No description available."; ?>
                    </span>

                    <div class="quote">
                        <i class="fa fa-quote-left"></i>
                        <p>Cash on Delivery available.</p>
                    </div>

                    <div class="cart-box">
                        <div class="price-row">
                            <span class="total-label">Total</span>
                            <span class="total-price">₹<?php echo $product['price']; ?></span>
                        </div>

                        <div class="cart-controls">
                            <div class="qty-control">
                                <button type="button" onclick="changeQty(-1)">−</button>
                                <input type="number" id="qty" value="1" min="1">
                                <button type="button" onclick="changeQty(1)">+</button>
                            </div>

                            <button type="button" onclick="addToCart()" class="cart-btn">
                                🛒 Add to Cart
                            </button>
                        </div>

                        <div id="msg" class="success-msg">
                            ✔ Product added to cart successfully
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<script src="assets/js/jquery-2.1.0.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/custom.js"></script>

<script>
function changeQty(value){
    let qty = document.getElementById("qty");
    let newQty = parseInt(qty.value) + value;

    if(newQty >= 1){
        qty.value = newQty;
    }
}

function addToCart(){
    var id = "<?php echo $product['id']; ?>";
    var name = "<?php echo addslashes($product['name']); ?>";
    var price = "<?php echo $product['price']; ?>";
    var image = "<?php echo addslashes($product['image']); ?>";
    var qty = document.getElementById("qty").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "add_to_cart.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function(){
        if(this.status == 200){
            document.getElementById("cart-count").innerText = this.responseText;

            let msg = document.getElementById("msg");
            msg.style.display = "block";

            setTimeout(function(){
                msg.style.display = "none";
            }, 2000);
        }
    };

    xhr.send(
        "id=" + encodeURIComponent(id) +
        "&name=" + encodeURIComponent(name) +
        "&price=" + encodeURIComponent(price) +
        "&image=" + encodeURIComponent(image) +
        "&qty=" + encodeURIComponent(qty)
    );
}
</script>

</body>
</html>