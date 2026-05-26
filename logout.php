<?php

session_start();

/* REMOVE ALL SESSION DATA */

session_unset();

/* DESTROY SESSION */

session_destroy();

/* REDIRECT TO LOGIN PAGE */

header("Location: loginpage.html");

exit();

?>
