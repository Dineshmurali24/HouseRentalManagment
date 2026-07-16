<?php
require_once __DIR__ . '/config/helpers.php';

session_destroy();
session_start();
set_flash('You have been logged out.');
redirect('index.php');