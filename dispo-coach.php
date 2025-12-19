<?php
session_start();
require_once 'connexion.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'sportif') {
    header("Location:log.php");
    exit;
}
?>