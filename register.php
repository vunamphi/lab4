<?php
include "user.php";
include "Db_utils.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["name"])
   && isset($_POST["username"]) && 
  isset($_POST["password"])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $name = $_POST['name'];
  $isError = false;
  if (empty($username) || empty($password) || empty($name)) {
    echo "khong duoc de trong";
    $isError = true;
  }
  if (strlen($password) < 6) {
    echo "Mat khau ko dc be hon 6 ky tu";
    $isError = true;
  }
  if(!$isError) {
    /**
     * tao moi 1 user
     * 
     * b1 kt tài khoản có chưa nếu có rồi thì báo lỗi 
     * 
     * b2 nếu không có thì thêm vào database
     */
   $sql = "select * from users where username=?";
   $db_untils = new DB_UTILS();
   $result = $db_untils->getAll($sql_checkUser, [$username]);
  var_dump($result);

  if (count($result) != 0){
    echo "tai khoan da ton tai";
  } 
  else{
    $insert_sql = "insert into users(name, username, password, status) values (?, ?, ?, ?)";
    $resul_insert = $db_untils->execute($insert_sql, [$name, $username, $password, 1]);


    echo "dang ky thanh cong";
  }
  }
} else {
  echo "loi";
}
?>

<!doctype html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Language" content="vi">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng ký - NovaMart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/styles.css" rel="stylesheet">
</head>

<body class="section-band">
  <main class="container py-5">
    <div class="auth-panel p-4 p-md-5 mx-auto" style="max-width:520px">
      <a class="navbar-brand fw-bold" href="index.html">NovaMart</a>
      <h1 class="h3 fw-bold mt-4">Tạo tài khoản</h1>
      <form method="POST" class="mt-3" action="">
        <label class="form-label">Họ tên</label><input type="text" name="name" class="form-control mb-3">
        <label class="form-label">Tai khoan</label><input class="form-control mb-3" name="username">
        <label class="form-label">Mật khẩu</label><input class="form-control" type="password" mb-3 name="password">
        <button type="submit" class="btn btn-brand w-100">Đăng ký</button>
      </form>
      <p class="mt-3 mb-0">Đã có tài khoản? <a href="login.html">Đăng nhập</a></p>
    </div>
  </main>
</body>

</html>