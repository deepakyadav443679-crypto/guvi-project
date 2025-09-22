<?php
session_start();
session_unset();
session_destroy();

// वापस login page पर भेज दो
header("Location: ../login.html");
exit;
?>
