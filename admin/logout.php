<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';

unset($_SESSION['admin_logged_in'], $_SESSION['admin_user']);
session_regenerate_id(true);
set_flash('success', 'You have been signed out from the Admin Dashboard.');
redirect('login.php');
