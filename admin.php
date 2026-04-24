<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

/* ADD PRODUCT */
if(isset($_POST['add_product'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    if(!empty($image)){
        $new_name = time() . "_" . basename($image);
        $folder = "assets/images/uploads/" . $new_name;

        move_uploaded_file($tmp_name, $folder);

        mysqli_query($conn, "INSERT INTO products(name, price, image, category) 
        VALUES('$name', '$price', '$folder', '$category')");

        echo "<script>alert('Product Added Successfully'); window.location='admin.php';</script>";
        exit();
    }
}

/* DELETE PRODUCT */
if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];

    mysqli_query($conn, "DELETE FROM products WHERE id=$id");

    echo "<script>alert('Product Deleted Successfully'); window.location='admin.php';</script>";
    exit();
}

/* UPDATE PRODUCT */
if(isset($_POST['update_product'])){

    $id = (int) $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $old_image = $_POST['old_image'];

    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    if(!empty($image)){
        $new_name = time() . "_" . basename($image);
        $folder = "assets/images/uploads/" . $new_name;
        move_uploaded_file($tmp_name, $folder);
    } else {
        $folder = $old_image;
    }

    mysqli_query($conn, "UPDATE products SET 
        name='$name',
        price='$price',
        category='$category',
        image='$folder'
        WHERE id=$id
    ");

    echo "<script>alert('Product Updated Successfully'); window.location='admin.php';</script>";
    exit();
}

/* DELETE ORDER */
if(isset($_GET['delete_order'])){
    $order_id = (int) $_GET['delete_order'];

    mysqli_query($conn, "DELETE FROM orders WHERE id=$order_id");

    echo "<script>alert('Order Deleted Successfully'); window.location='admin.php?show=orders';</script>";
    exit();
}

/* FILTER */
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';
$show_page = isset($_GET['show']) ? $_GET['show'] : 'products';

/* COUNTS */
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];
$total_men = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE category='men'"))['total'];
$total_women = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE category='women'"))['total'];
$total_kids = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE category='kids'"))['total'];
$total_accessories = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE category='accessories'"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body{
            margin:0;
            background:#f4f7fb;
            font-family:Arial, sans-serif;
        }

        .sidebar{
            position:fixed;
            top:0;
            left:0;
            width:240px;
            height:100vh;
            background:#111827;
            color:white;
            padding:25px 15px;
        }

        .sidebar h2{
            text-align:center;
            font-size:22px;
            margin-bottom:25px;
            font-weight:700;
        }

        .sidebar a{
            display:block;
            color:#e5e7eb;
            text-decoration:none;
            padding:12px 14px;
            margin-bottom:8px;
            border-radius:10px;
            font-size:15px;
        }

        .sidebar a:hover,
        .sidebar a.active{
            background:#374151;
            color:#fff;
        }

        .sidebar a i{
            margin-right:10px;
        }

        .main-content{
            margin-left:240px;
            padding:30px;
        }

        .page-title{
            font-size:30px;
            font-weight:700;
            color:#111827;
            margin-bottom:20px;
        }

        .stat-card{
            border:none;
            border-radius:16px;
            padding:20px;
            color:#fff;
            box-shadow:0 6px 18px rgba(0,0,0,0.08);
            margin-bottom:20px;
        }

        .bg-blue{background:#2563eb;}
        .bg-green{background:#10b981;}
        .bg-pink{background:#ec4899;}
        .bg-yellow{background:#f59e0b;}
        .bg-purple{background:#8b5cf6;}
        .bg-darkblue{background:#0ea5e9;}

        .stat-card h3{
            margin:0;
            font-size:28px;
            font-weight:700;
        }

        .content-box{
            background:white;
            padding:25px;
            border-radius:18px;
            box-shadow:0 6px 18px rgba(0,0,0,0.07);
            margin-bottom:30px;
        }

        .category-title{
            background:#111827;
            color:white;
            padding:12px 16px;
            border-radius:10px;
            margin:25px 0 15px;
            font-weight:700;
        }

        .table img{
            width:70px;
            height:70px;
            object-fit:cover;
            border-radius:10px;
            border:1px solid #ddd;
        }

        .table th,
        .table td{
            vertical-align:middle;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>

    <a href="admin.php" class="<?php if($show_page=='products' && $selected_category=='all') echo 'active'; ?>">
        <i class="fa fa-dashboard"></i> Dashboard
    </a>

    <a href="admin.php" class="<?php if($show_page=='products' && $selected_category=='all') echo 'active'; ?>">
        <i class="fa fa-shopping-bag"></i> Products
    </a>

    <a href="#" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="fa fa-plus-circle"></i> Add Product
    </a>

    <a href="admin.php?category=men" class="<?php if($selected_category=='men') echo 'active'; ?>">
        <i class="fa fa-male"></i> Men
    </a>

    <a href="admin.php?category=women" class="<?php if($selected_category=='women') echo 'active'; ?>">
        <i class="fa fa-female"></i> Women
    </a>

    <a href="admin.php?category=kids" class="<?php if($selected_category=='kids') echo 'active'; ?>">
        <i class="fa fa-child"></i> Kids
    </a>

    <a href="admin.php?category=accessories" class="<?php if($selected_category=='accessories') echo 'active'; ?>">
        <i class="fa fa-diamond"></i> Accessories
    </a>

    <a href="admin.php?show=orders" class="<?php if($show_page=='orders') echo 'active'; ?>">
        <i class="fa fa-list"></i> Orders
    </a>

    <a href="logout.php">
        <i class="fa fa-sign-out"></i> Logout
    </a>
</div>

<div class="main-content">

    <h1 class="page-title">Dashboard</h1>

    <div class="row">
        <div class="col-md-2">
            <div class="stat-card bg-darkblue">
                <h3><?php echo $total_products; ?></h3>
                <p>Total Products</p>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stat-card bg-green">
                <h3><?php echo $total_men; ?></h3>
                <p>Men</p>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stat-card bg-pink">
                <h3><?php echo $total_women; ?></h3>
                <p>Women</p>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stat-card bg-yellow">
                <h3><?php echo $total_kids; ?></h3>
                <p>Kids</p>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stat-card bg-purple">
                <h3><?php echo $total_accessories; ?></h3>
                <p>Accessories</p>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stat-card bg-blue">
                <h3><?php echo $total_orders; ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
    </div>

    <?php if($show_page != 'orders'){ ?>

    <div class="content-box" id="products-section">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 style="margin:0;">
                <?php 
                if($selected_category == 'all'){
                    echo "Products List";
                } else {
                    echo ucfirst($selected_category) . " Products";
                }
                ?>
            </h2>

            <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="fa fa-plus"></i> Add Product
            </button>
        </div>

        <?php
        $categories = [
            'men' => ['label' => 'Men Products', 'id' => 'men-section'],
            'women' => ['label' => 'Women Products', 'id' => 'women-section'],
            'kids' => ['label' => 'Kids Products', 'id' => 'kids-section'],
            'accessories' => ['label' => 'Accessories Products', 'id' => 'accessories-section']
        ];

        foreach($categories as $cat_value => $cat_info){

            if($selected_category != 'all' && $selected_category != $cat_value){
                continue;
            }

            $products = mysqli_query($conn, "SELECT * FROM products WHERE category='$cat_value' ORDER BY id DESC");
        ?>

        <div id="<?php echo $cat_info['id']; ?>" class="category-title">
            <?php echo $cat_info['label']; ?>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <tr>
                    <th>Sl No</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>

                <?php
                $sl = 1;

                if(mysqli_num_rows($products) > 0){
                    while($row = mysqli_fetch_assoc($products)){
                ?>
                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><img src="<?php echo $row['image']; ?>"></td>
                    <td><?php echo $row['name']; ?></td>
                    <td>₹<?php echo $row['price']; ?></td>
                    <td><?php echo ucfirst($row['category']); ?></td>

                    <td>
                        <button
                            type="button"
                            class="btn btn-primary btn-sm editBtn"
                            data-bs-toggle="modal"
                            data-bs-target="#editProductModal"
                            data-id="<?php echo $row['id']; ?>"
                            data-name="<?php echo htmlspecialchars($row['name']); ?>"
                            data-price="<?php echo htmlspecialchars($row['price']); ?>"
                            data-category="<?php echo htmlspecialchars($row['category']); ?>"
                            data-image="<?php echo htmlspecialchars($row['image']); ?>">
                            Edit
                        </button>
                    </td>

                    <td>
                        <a href="admin.php?delete=<?php echo $row['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this product?');">
                            Delete
                        </a>
                    </td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="7">No products found</td>
                </tr>
                <?php } ?>

            </table>
        </div>

        <?php } ?>
    </div>

    <?php } ?>

    <?php if($show_page == 'orders'){ ?>

    <div class="content-box" id="orders">
        <h2>Orders Details</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <tr>
                    <th>Sl No</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Delete</th>
                </tr>

                <?php
                $sl = 1;
                $order_res = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

                if(mysqli_num_rows($order_res) > 0){
                    while($row = mysqli_fetch_assoc($order_res)){
                ?>
                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><img src="<?php echo $row['image']; ?>"></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td>₹<?php echo $row['price']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['customer_name']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['address']; ?></td>
                    <td>
                        <a href="admin.php?delete_order=<?php echo $row['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this order?');">
                            Delete
                        </a>
                    </td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="9">No orders found</td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <?php } ?>

</div>

<!-- ADD PRODUCT MODAL -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">

                <div class="modal-header">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" name="name" class="form-control mb-3" placeholder="Product Name" required>

                    <input type="text" name="price" class="form-control mb-3" placeholder="Price" required>

                    <select name="category" class="form-select mb-3" required>
                        <option value="">Select Category</option>
                        <option value="men">Men</option>
                        <option value="women">Women</option>
                        <option value="kids">Kids</option>
                        <option value="accessories">Accessories</option>
                    </select>

                    <input type="file" name="image" class="form-control" required>
                </div>

                <div class="modal-footer">
                    <button type="submit" name="add_product" class="btn btn-dark">Add Product</button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- EDIT PRODUCT MODAL -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="old_image" id="edit_old_image">

                    <input type="text" name="name" id="edit_name" class="form-control mb-3" required>

                    <input type="text" name="price" id="edit_price" class="form-control mb-3" required>

                    <select name="category" id="edit_category" class="form-select mb-3" required>
                        <option value="men">Men</option>
                        <option value="women">Women</option>
                        <option value="kids">Kids</option>
                        <option value="accessories">Accessories</option>
                    </select>

                    <p>Current Image</p>
                    <img src="" id="edit_preview" width="90" height="90" style="object-fit:cover;border-radius:10px;" class="mb-3">

                    <input type="file" name="image" class="form-control">
                    <small>Leave blank if you do not want to change image</small>
                </div>

                <div class="modal-footer">
                    <button type="submit" name="update_product" class="btn btn-success">Update Product</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.editBtn').forEach(function(button){
    button.addEventListener('click', function(){
        document.getElementById('edit_id').value = this.dataset.id;
        document.getElementById('edit_name').value = this.dataset.name;
        document.getElementById('edit_price').value = this.dataset.price;
        document.getElementById('edit_category').value = this.dataset.category;
        document.getElementById('edit_old_image').value = this.dataset.image;
        document.getElementById('edit_preview').src = this.dataset.image;
    });
});
</script>

</body>
</html>