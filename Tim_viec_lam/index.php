<?php 
session_start();

if(isset($_SESSION['user']) && ($_SESSION['level']==0)){
	// Ứng viên
	include "views/layout/header_ungvien.php"; // Bạn sẽ tạo file này
	include("control/route.php");
	include "views/layout/footer.php";

} else if(isset($_SESSION['user']) && ($_SESSION['level']==1)){	
	// Nhà tuyển dụng
	include "views/layout/header_nhatuyendung.php";
	include("control/route.php");
	include "views/layout/footer.php";

} else if(isset($_SESSION['user']) && ($_SESSION['level']==2)){
	// Quản trị viên
	include "views/layout/header_admin.php";
	include "views/admin/menu.php";
	include("control/route.php");
	include("views/admin/footer.php");

} else {
	// Khách vãng lai
	include "views/layout/header.php";
	include("control/route.php");
	include "views/layout/footer.php";
}




?>