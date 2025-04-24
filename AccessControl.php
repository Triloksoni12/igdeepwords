<?php
class AccessControl {
    public static function hasAccess($requiredGroup) {
        if (!isset($_SESSION['user_groups'])) {
            return false;
        }
        return in_array($requiredGroup, $_SESSION['user_groups']);
    }
}