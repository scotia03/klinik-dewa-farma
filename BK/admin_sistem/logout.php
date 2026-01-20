<?php
session_start();
session_destroy();
header('Location: loginDokter.php');
exit;
?>