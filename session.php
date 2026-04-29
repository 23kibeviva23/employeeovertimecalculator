<?php
session_start();

if (!isset($_SESSION['employees'])) {
    $_SESSION['employees'] = [];
}

$employees = &$_SESSION['employees'];
?>