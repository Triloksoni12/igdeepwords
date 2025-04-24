<?php
session_start();
header('Content-Type: application/json');

// Simulated data fetching logic based on date range
$dateRange = isset($_GET['dateRange']) ? $_GET['dateRange'] : 'last_week';

$data = [];

switch ($dateRange) {
    case 'last_week':
        $data = [
            'performance' => [65, 59, 80, 81, 56, 55],
            'attendance' => [90, 85, 88, 92, 95, 93],
            'completion' => [70, 75, 60, 80, 90, 85],
            'tasks' => [5, 8, 12, 10],
            'hours' => [40, 38, 45, 42],
            'feedback' => [4.5, 4.7, 4.8, 4.6],
        ];
        break;

    case 'last_month':
        $data = [
            'performance' => [70, 65, 75, 80, 85, 90],
            'attendance' => [88, 89, 90, 91, 92, 93],
            'completion' => [75, 70, 80, 85, 90, 95],
            'tasks' => [6, 10, 8, 12],
            'hours' => [42, 40, 45, 48],
            'feedback' => [4.6, 4.8, 4.7, 4.9],
        ];
        break;

    case 'last_year':
        $data = [
            'performance' => [60, 70, 80, 90, 85, 75, 65, 70, 80, 90, 95, 100],
            'attendance' => [85, 88, 90, 92, 93, 91, 90, 88, 89, 90, 92, 94],
            'completion' => [60, 65, 70, 75, 80, 85, 90, 95, 100, 95, 90, 85],
            'tasks' => [5, 6, 8, 10, 12, 15, 10, 8, 6, 5, 7, 9],
            'hours' => [40, 42, 38, 45, 50, 48, 46, 44, 42, 40, 45, 50],
            'feedback' => [4.5, 4.6, 4.7, 4.8, 4.9, 5.0, 4.8, 4.7, 4.6, 4.5, 4.4, 4.3],
        ];
        break;

    default:
        $data = [
            'performance' => [65, 59, 80, 81, 56, 55],
            'attendance' => [90, 85, 88, 92, 95, 93],
            'completion' => [70, 75, 60, 80, 90, 85],
            'tasks' => [5, 8, 12, 10],
            'hours' => [40, 38, 45, 42],
            'feedback' => [4.5, 4.7, 4.8, 4.6],
        ];
        break;
}

echo json_encode($data);
?>