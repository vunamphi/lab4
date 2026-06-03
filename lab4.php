```php id="dth3cc"
<?php
session_start();
require_once 'Db_utils.php';

$db = new DB_UTILS();



// ===================================
// THÊM SẢN PHẨM
// ===================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['update'])) {

    $productId = $_POST["productId"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $image = $_POST["image"];

    $sql = "INSERT INTO product(product_id, description, price, image)
            VALUES (?, ?, ?, ?)";

    $db->execute($sql, [
        $productId,
        $description,
        $price,
        $image
    ]);

    $_SESSION['success'] = "Thêm sản phẩm thành công";

    header("Location: lab4.php");
    exit();
}



// ===================================
// XÓA SẢN PHẨM
// ===================================
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $sql = "DELETE FROM product WHERE id = ?";

    $db->execute($sql, [$id]);

    $_SESSION['success'] = "Xóa sản phẩm thành công";

    header("Location: lab4.php");
    exit();
}



// ===================================
// LẤY THÔNG TIN SẢN PHẨM CẦN SỬA
// ===================================
$editProduct = null;

if(isset($_GET['edit'])){

    $id = $_GET['edit'];

    $sql = "SELECT * FROM product WHERE id = ?";

    $editProduct = $db->getOne($sql, [$id]);
}



// ===================================
// UPDATE SẢN PHẨM
// ===================================
if(isset($_POST['update'])){

    $id = $_POST['id'];
    $productId = $_POST["productId"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $image = $_POST["image"];

    $sql = "UPDATE product
            SET product_id = ?,
                description = ?,
                price = ?,
                image = ?
            WHERE id = ?";

    $db->execute($sql, [
        $productId,
        $description,
        $price,
        $image,
        $id
    ]);

    $_SESSION['success'] = "Cập nhật sản phẩm thành công";

    header("Location: lab4.php");
    exit();
}



// ===================================
// LẤY DANH SÁCH SẢN PHẨM
// ===================================
$products = $db->getAll("SELECT * FROM product");



// ===================================
// THÊM DỮ LIỆU MẪU
// ===================================
if(count($products) == 0){

    $sampleProducts = [

        [
            "product_id" => "SP001",
            "description" => "Áo thun nam cotton mềm, thoáng mát.",
            "price" => "199.000đ",
            "image" => "https://via.placeholder.com/400x250"
        ],

        [
            "product_id" => "SP002",
            "description" => "Giày thể thao nhẹ, phù hợp đi học và đi chơi.",
            "price" => "499.000đ",
            "image" => "https://via.placeholder.com/400x250"
        ],

        [
            "product_id" => "SP003",
            "description" => "Balo thời trang chống nước, nhiều ngăn tiện lợi.",
            "price" => "350.000đ",
            "image" => "https://via.placeholder.com/400x250"
        ]

    ];

    foreach($sampleProducts as $item){

        $sql = "INSERT INTO product(product_id, description, price, image)
                VALUES (?, ?, ?, ?)";

        $db->execute($sql, [
            $item['product_id'],
            $item['description'],
            $item['price'],
            $item['image']
        ]);
    }

    $products = $db->getAll("SELECT * FROM product");
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Quản lý sản phẩm</title>

<style>

*{
    box-sizing:border-box;
    margin:0;
    padding:0;
    font-family:Arial,sans-serif;
}

body{
    background:#f4f6f8;
    padding:30px;
    color:#222;
}

h1,h2{
    text-align:center;
    margin-bottom:25px;
}

.alert{
    max-width:600px;
    margin:0 auto 20px;
    background:#16a34a;
    color:white;
    padding:15px;
    border-radius:10px;
    text-align:center;
    font-weight:bold;
}

.product-form{
    max-width:600px;
    margin:0 auto 35px;
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-weight:bold;
}

.form-group input,
.form-group textarea{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
}

.form-group textarea{
    min-height:90px;
    resize:vertical;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    color:#fff;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

.btn-add{
    background:#2563eb;
}

.btn-add:hover{
    background:#1d4ed8;
}

.btn-edit{
    display:block;
    margin-top:12px;
    background:#f59e0b;
    text-align:center;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
    color:white;
    font-weight:bold;
}

.btn-edit:hover{
    background:#d97706;
}

.btn-delete{
    display:block;
    margin-top:12px;
    background:#dc2626;
    text-align:center;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
    color:white;
    font-weight:bold;
}

.btn-delete:hover{
    background:#b91c1c;
}

.product-list{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    max-width:1000px;
    margin:0 auto;
}

.product-card{
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    transition:transform 0.2s;
}

.product-card:hover{
    transform:translateY(-5px);
}

.product-card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

.product-info{
    padding:16px;
}

.product-id{
    font-size:14px;
    color:#666;
    margin-bottom:8px;
}

.product-description{
    font-size:16px;
    margin-bottom:12px;
    line-height:1.5;
}

.product-price{
    font-size:20px;
    font-weight:bold;
    color:#e63946;
}

</style>
</head>

<body>

<h1>Quản lý sản phẩm</h1>

<?php
if(isset($_SESSION['success'])){
?>

<div class="alert">
    <?= $_SESSION['success'] ?>
</div>

<?php
unset($_SESSION['success']);
}
?>

<form class="product-form" method="POST">

<h2>
<?= $editProduct ? "Sửa sản phẩm" : "Thêm sản phẩm" ?>
</h2>

<?php if($editProduct){ ?>

<input type="hidden" name="id" value="<?= $editProduct['id'] ?>">

<?php } ?>

<div class="form-group">

<label>ID sản phẩm</label>

<input
type="text"
name="productId"
placeholder="Ví dụ: SP004"
required
value="<?= $editProduct['product_id'] ?? '' ?>">

</div>

<div class="form-group">

<label>Mô tả</label>

<textarea
name="description"
placeholder="Nhập mô tả sản phẩm"
required><?= $editProduct['description'] ?? '' ?></textarea>

</div>

<div class="form-group">

<label>Giá</label>

<input
type="text"
name="price"
placeholder="Ví dụ: 250.000đ"
required
value="<?= $editProduct['price'] ?? '' ?>">

</div>

<div class="form-group">

<label>Hình ảnh</label>

<input
type="url"
name="image"
placeholder="Nhập link hình ảnh"
required
value="<?= $editProduct['image'] ?? '' ?>">

</div>

<?php if($editProduct){ ?>

<button class="btn-add" type="submit" name="update">
Cập nhật sản phẩm
</button>

<?php }else{ ?>

<button class="btn-add" type="submit">
Thêm sản phẩm
</button>

<?php } ?>

</form>

<h2>Danh sách sản phẩm</h2>

<div class="product-list">

<?php
foreach($products as $product){
?>

<div class="product-card">

<img
src="<?= $product['image'] ?>"
alt="Hình ảnh sản phẩm">

<div class="product-info">

<p class="product-id">
ID: <?= $product['product_id'] ?>
</p>

<p class="product-description">
Mô tả:
<?= $product['description'] ?>
</p>

<p class="product-price">
Giá:
<?= $product['price'] ?>
</p>

<a
class="btn-edit"
href="?edit=<?= $product['id'] ?>">

Sửa

</a>

<a
class="btn-delete"
href="?delete=<?= $product['id'] ?>"
onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">

Xóa

</a>

</div>

</div>

<?php } ?>

</div>

</body>
</html>
```
