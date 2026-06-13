<?php
if (!session_id()) session_start();

// Autoload Core dan Router Sederhana
require_once 'config/database.php';
require_once 'app/core/App.php';
require_once 'app/core/Controller.php';

$app = new App();