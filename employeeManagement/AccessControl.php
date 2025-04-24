<?php
session_start();
require_once __DIR__ . '/../helpers/AccessControl.php';

if (!AccessControl::hasAccess('HR Managers')) {
    die('Access Denied');
}

// Rest of your add employees code