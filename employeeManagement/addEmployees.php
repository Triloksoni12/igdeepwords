<?php
session_start();
require_once __DIR__ . './AccessControl.php';

if (!AccessControl::hasAccess('HR Managers')) {
    die('Access Denied');
}

// Rest of your add employees code