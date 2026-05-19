<?php
// logout.php - Déconnexion
session_start();
session_destroy();
header('Location: auth.php');
exit();
?>