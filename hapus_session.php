<?php 
require_once 'session.php';

session_unset();
session_destroy(); 

echo "Session telah dihapus.";
?>