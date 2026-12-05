<?php
session_start();

session_unset();
// Encerra a sessão (desloga)
session_destroy();
header("location: login.php");
exit;
