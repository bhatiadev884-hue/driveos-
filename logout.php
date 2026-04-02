<?php
require_once __DIR__ . '/../includes/functions.php';

session_unset();
session_destroy();
session_start(); // Need to restart session temporarily to set flash message
setFlashMessage('success', 'You have been logged out successfully.');
redirect('../index.php');
