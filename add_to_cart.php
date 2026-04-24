<?php
session_start();

if(isset($_POST['id'])){

    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $qty = (int)$_POST['qty'];

    if($qty < 1){
        $qty = 1;
    }

    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price,
            'qty' => $qty,
            'image' => $image
        ];
    }

    echo count($_SESSION['cart']);
}
?>