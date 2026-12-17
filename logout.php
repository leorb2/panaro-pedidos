<?php
// logout.php — cierra la sesión y olvida este dispositivo
require 'config.php';
session_start_safe();
recordar_olvidar();
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
