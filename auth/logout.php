<?php
setcookie('is_admin', '', time() - 3600, '/');
header('location:../index.php');
