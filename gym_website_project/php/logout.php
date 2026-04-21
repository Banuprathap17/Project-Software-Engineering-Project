<?php
session_start();

/* remove session data */
session_unset();
session_destroy();

/* go to welcome page */
header("Location: /index.php");
exit();
?>