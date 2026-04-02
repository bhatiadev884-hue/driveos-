<?php
require_once "includes/functions.php";
$_SESSION['test'] = 'works';
echo "Session save path: " . session_save_path() . "\n";
echo "Session value: " . (isset($_SESSION['test']) ? $_SESSION['test'] : 'FAILED');
echo "\n";
?>
