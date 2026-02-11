<?php
include '../page/header.php';
if(!isset($_COOKIE['is_admin'])){
    header('location:../auth/login.php');
    exit;
}
?>
    <h1>Welcome, Admin!</h1>
    <a href="../auth/logout.php" class="btn btn-primary">Logout</a>

    <?php include '../page/footer.php'; ?>