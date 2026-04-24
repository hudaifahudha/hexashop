<?php
session_start();

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // SIMPLE LOGIN (you can change)
    if($username == "admin" && $password == "20045"){
        $_SESSION['admin'] = $username;
        header("Location: admin.php");
        exit();
    }else{
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            background:#111827;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .login-box{
            background:#fff;
            padding:30px;
            border-radius:12px;
            width:350px;
            box-shadow:0 5px 15px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<div class="login-box">
    <h3 class="text-center mb-4">Admin Login</h3>

    <?php if(isset($error)){ ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button name="login" class="btn btn-dark w-100">Login</button>
    </form>
</div>

</body>
</html>