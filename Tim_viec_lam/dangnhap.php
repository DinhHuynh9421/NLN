<?php 
session_start();
include("control/master_control.php");
if(isset($_POST['submit'])){
	$username = $_POST['username'];
	$password = $_POST['password'];
	$level = isset($_POST['level']) ? (int)$_POST['level'] : -1; // THÊM DÒNG NÀY
	$log = new master_control();
	$log->login($username,$password,$level); //truyen level vào hàm login

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>NQC</title>
	<link rel="stylesheet" type="text/css" href="public/css/login.css">
	
</head>
<body>
	<a class="navbar-brand" href="index.php"><img class="logo" style="" src="public/img/logo.png?v=<?=time()?>" width="150px"></a>
	<form class="box" action="" method="POST">
		<h1>Đăng nhập</h1>
		<input type="text" name="username" placeholder="Tài khoản" minlength="3" required="">
		<input type="password" name="password" placeholder="Mật khẩu" minlength="3" required="">

		<!-- PHẦN THÊM VÀO: chọn vai trò -->
		<p style="color:white;">Chọn vai trò:</p>
		<label style="color:white;"><input type="radio" name="level" value="0" checked> Ứng viên</label><br>
		<label style="color:white;"><input type="radio" name="level" value="1"> Nhà tuyển dụng</label><br>
		<label style="color:white;"><input type="radio" name="level" value="2"> Quản trị viên</label>

		<p style="color: red;"><?php if(isset($_SESSION['thongbao']))echo $_SESSION['thongbao']; unset($_SESSION['thongbao']);?></p>
		<input type="submit" name="submit" value="Đăng nhập">
		<a class="dk" href="dangky.php">Chưa có tài khoản ?</a>
	</form>
</body>
</html>