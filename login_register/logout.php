<?php
session_start();
session_destroy();
header("Location: /newbrightononline/login_register/login.php");
exit;
