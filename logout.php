<link rel="stylesheet" href="university_css.css">
<?php
session_start();
session_destroy();
header(header: "Location: login.php");
exit();
?>
