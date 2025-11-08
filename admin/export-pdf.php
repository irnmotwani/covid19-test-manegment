<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
require_once '../includes/SimplePDF.php';
require_once '../includes/ExportHelper.php';

$report_type = $_GET['type'] ?? 'summary';

$database = new Database();
$db = $database->getConnection();
$exporter = new ExportHelper($db);

// Create PDF instance
$pdf = new SimplePDF('COVID-19 Test Management Report');

// Add header
$pdf->addHeader('COVID-19 Test Management System - Comprehensive Report');

// Get and add statistics
$stats_query = "SELECT 
    COUNT(DISTINCT u.id) as total_users,
    COUNT(DISTINCT h.id) as total_hospitals,
    COUNT(tr.id) as total_tests,
    COUNT(CASE WHEN tr.status = 'Pending' THEN 1 END) as pending_tests,
    COUNT(CASE WHEN tr.status = 'Approved' THEN 1 END) as approved_tests,
    COUNT(CASE WHEN tr.status = 'Completed' THEN 1 END) as completed_tests,
    COUNT(CASE WHEN trs.result = 'Positive' THEN 1 END) as positive_results,
    COUNT(CASE WHEN trs.result = 'Negative' THEN 1 END) as negative_results
    FROM users u
    CROSS JOIN hospitals h
    LEFT JOIN test_requests tr ON 1=1
    LEFT JOIN test_results trs ON tr.id = trs.test_request_id";

$stats_stmt = $db->prepare($stats_query);
$stats_stmt->execute();
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

// Add statistics boxes
$pdf->addSubHeader('System Overview');
$pdf->addStatBox('Total Users', $stats['total_users'], '#2c5aa0');
$pdf->addStatBox('Hospitals', $stats['total_hospitals'], '#2c5aa0');
$pdf->addStatBox('Total Tests', $stats['total_tests'], '#2c5aa0');
$pdf->addStatBox('Completed', $stats['completed_tests'], '#10b981');

$pdf->addSubHeader('Test Results Summary');
$pdf->addStatBox('Positive Cases', $stats['positive_results'], '#dc3545');
$pdf->addStatBox('Negative Cases', $stats['negative_results'], '#28a745');
$pdf->addStatBox('Pending Tests', $stats['pending_tests'], '#f59e0b');

// Add recent test data
$recent_query = "SELECT 
    tr.test_id as 'Test ID',
    u.full_name as 'Patient Name',
    tr.test_type as 'Test Type',
    tr.status as 'Status',
    COALESCE(trs.result, 'Pending') as 'Result',
    COALESCE(h.name, 'Not Assigned') as 'Hospital',
    COALESCE(DATE_FORMAT(trs.tested_date, '%M %d, %Y'), '-') as 'Tested Date'
    FROM test_requests tr 
    JOIN users u ON tr.user_id = u.id 
    LEFT JOIN hospitals h ON tr.hospital_id = h.id 
    LEFT JOIN test_results trs ON tr.id = trs.test_request_id 
    ORDER BY tr.created_at DESC 
    LIMIT 25";

$recent_stmt = $db->prepare($recent_query);
$recent_stmt->execute();
$recent_data = $recent_stmt->fetchAll(PDO::FETCH_ASSOC);

if (!empty($recent_data)) {
    $pdf->addSubHeader('Recent Test Records (Last 25)');
    $headers = array_keys($recent_data[0]);
    $pdf->addTable($recent_data, $headers);
}

// Add hospital performance if requested
if ($report_type === 'detailed') {
    $hospital_data = $exporter->getHospitalsData();
    if (!empty($hospital_data)) {
        $pdf->addSubHeader('Hospital Performance');
        $headers = array_keys($hospital_data[0]);
        $pdf->addTable($hospital_data, $headers);
    }
}

// Output the PDF
$filename = 'covid_test_report_' . date('Y-m-d_H-i-s') . '.html';
$pdf->output($filename);
?>