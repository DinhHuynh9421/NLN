<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Ứng viên - NQC</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
	
	<!-- CSS chung -->
	<link rel="stylesheet" type="text/css" href="public/css/index.css">
	<link rel="stylesheet" type="text/css" href="public/css/vieclam.css">
</head>
<body>
	<nav class="navbar navbar-expand-sm navbar-dark">
		<a class="navbar-brand" href="index.php">
			<img style="margin-left: 30px;" src="public/img/logo.png?v=<?=time()?>" width="80px">
		</a>
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
			<span class="navbar-toggler-icon"></span>
		</button>

		<div class="collapse navbar-collapse" id="collapsibleNavbar">
			<ul class="navbar-nav ml-auto">
				<li class="nav-item dropdown no_css" style="margin-right: 50px;">
					<a class="nav-link dropdown-toggle" href="index.php" id="navbardrop" data-toggle="dropdown">
						<img class="mt-2 rounded-circle" src="upload/<?=$_SESSION["avatar"]?>" width="50px" height="50px">
						<span style="margin-left: 10px;"><?=$_SESSION["user"]?></span>
					</a>
					<div class="dropdown-menu">
						<a class="dropdown-item" href="#">Hồ sơ của tôi</a> <!-- sau này bạn có thể thay bằng link thật -->
						<a class="dropdown-item" href="?controller=user&action=dangxuat">Đăng xuất</a>
					</div>
				</li>
				
				<li class="nav-item">
					<a class="nav-link" href="?controller=job&action=search&hinhthuc=tatca&nghe=tatca&diadiem=0&keyword=">Tìm việc</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="#">Việc đã ứng tuyển</a> <!-- bạn có thể tạo controller riêng -->
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php#contact">Liên hệ</a>
				</li>
			</ul>
		</div>
	</nav>
