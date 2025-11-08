<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get comprehensive statistics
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

// Get recent results
$results_query = "SELECT tr.test_id, u.full_name, tr.test_type, trs.result, trs.tested_date, h.name as hospital_name
                  FROM test_results trs
                  JOIN test_requests tr ON trs.test_request_id = tr.id
                  JOIN users u ON tr.user_id = u.id
                  LEFT JOIN hospitals h ON tr.hospital_id = h.id
                  ORDER BY trs.tested_date DESC
                  LIMIT 10";
$results_stmt = $db->prepare($results_query);
$results_stmt->execute();
$recent_results = $results_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get monthly test data for chart
$monthly_query = "SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    COUNT(*) as test_count,
    COUNT(CASE WHEN status = 'Completed' THEN 1 END) as completed_count
    FROM test_requests 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month";
$monthly_stmt = $db->prepare($monthly_query);
$monthly_stmt->execute();
$monthly_data = $monthly_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get hospital performance
$hospital_query = "SELECT h.name, 
    COUNT(tr.id) as total_tests,
    COUNT(CASE WHEN tr.status = 'Completed' THEN 1 END) as completed_tests,
    ROUND(COUNT(CASE WHEN tr.status = 'Completed' THEN 1 END) * 100.0 / COUNT(tr.id), 1) as completion_rate
    FROM hospitals h
    LEFT JOIN test_requests tr ON h.id = tr.hospital_id
    GROUP BY h.id, h.name
    HAVING total_tests > 0
    ORDER BY completion_rate DESC";
$hospital_stmt = $db->prepare($hospital_query);
$hospital_stmt->execute();
$hospital_performance = $hospital_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - COVID-19 Test Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <i class="fas fa-virus"></i>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="test-requests.php">Test Requests</a></li>
                <li><a href="hospitals.php">Hospitals</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="dashboard">
        <div class="dashboard-header">
            <h1><i class="fas fa-chart-bar"></i> Reports & Analytics</h1>
            <p>Comprehensive system reports and statistics</p>
        </div>

        <!-- Key Metrics -->
        <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 2rem;">
            <div class="stat-card">
                <i class="fas fa-users total"></i>
                <h3><?php echo $stats['total_users']; ?></h3>
                <p>Total Users</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-hospital total"></i>
                <h3><?php echo $stats['total_hospitals']; ?></h3>
                <p>Hospitals</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-vial total"></i>
                <h3><?php echo $stats['total_tests']; ?></h3>
                <p>Total Tests</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle completed"></i>
                <h3><?php echo $stats['completed_tests']; ?></h3>
                <p>Completed</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i>
                <h3><?php echo $stats['positive_results']; ?></h3>
                <p>Positive Cases</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-check" style="color: #10b981;"></i>
                <h3><?php echo $stats['negative_results']; ?></h3>
                <p>Negative Cases</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <!-- Monthly Trends Chart -->
            <div class="table-container">
                <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                    <i class="fas fa-chart-line"></i> Monthly Test Trends
                </h3>
                <div style="padding: 1.5rem;">
                    <canvas id="monthlyChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- Test Status Distribution -->
            <div class="table-container">
                <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                    <i class="fas fa-pie-chart"></i> Test Status Distribution
                </h3>
                <div style="padding: 1.5rem;">
                    <canvas id="statusChart" width="300" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Hospital Performance -->
        <div class="table-container" style="margin-bottom: 2rem;">
            <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <i class="fas fa-hospital"></i> Hospital Performance
            </h3>
            <?php if (count($hospital_performance) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Hospital Name</th>
                            <th>Total Tests</th>
                            <th>Completed Tests</th>
                            <th>Completion Rate</th>
                            <th>Performance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hospital_performance as $hospital): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($hospital['name']); ?></td>
                                <td><?php echo $hospital['total_tests']; ?></td>
                                <td><?php echo $hospital['completed_tests']; ?></td>
                                <td><?php echo $hospital['completion_rate']; ?>%</td>
                                <td>
                                    <div style="background: #e5e7eb; border-radius: 10px; height: 20px; overflow: hidden;">
                                        <div style="background: <?php echo $hospital['completion_rate'] >= 80 ? '#10b981' : ($hospital['completion_rate'] >= 60 ? '#f59e0b' : '#ef4444'); ?>; height: 100%; width: <?php echo $hospital['completion_rate']; ?>%; transition: width 0.3s;"></div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="padding: 2rem; text-align: center; color: #6b7280;">
                    <p>No hospital performance data available.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recent Test Results -->
        <div class="table-container">
            <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <i class="fas fa-clipboard-check"></i> Recent Test Results
            </h3>
            <?php if (count($recent_results) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Test ID</th>
                            <th>Patient Name</th>
                            <th>Test Type</th>
                            <th>Result</th>
                            <th>Tested Date</th>
                            <th>Hospital</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_results as $result): ?>
                            <tr>
                                <td><strong style="color: #2c5aa0;"><?php echo htmlspecialchars($result['test_id']); ?></strong></td>
                                <td><?php echo htmlspecialchars($result['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($result['test_type']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $result['result'] == 'Positive' ? 'status-cancelled' : 'status-approved'; ?>">
                                        <?php echo htmlspecialchars($result['result']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($result['tested_date'])); ?></td>
                                <td><?php echo htmlspecialchars($result['hospital_name']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="padding: 2rem; text-align: center; color: #6b7280;">
                    <p>No test results available.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Export Options -->
        <div style="text-align: center; margin-top: 2rem;">
            <button onclick="exportReport('pdf')" class="btn" style="margin: 0.5rem;">
                <i class="fas fa-file-pdf"></i> Export PDF Report
            </button>
            <button onclick="exportReport('csv', 'requests')" class="btn btn-secondary" style="margin: 0.5rem;">
                <i class="fas fa-file-csv"></i> Export Test Requests
            </button>
            <button onclick="exportReport('csv', 'results')" class="btn btn-secondary" style="margin: 0.5rem;">
                <i class="fas fa-file-csv"></i> Export Test Results
            </button>
            <button onclick="exportReport('csv', 'hospitals')" class="btn btn-secondary" style="margin: 0.5rem;">
                <i class="fas fa-file-csv"></i> Export Hospitals
            </button>
            <button onclick="printReport()" class="btn btn-secondary" style="margin: 0.5rem;">
                <i class="fas fa-print"></i> Print Report
            </button>
        </div>
    </div>

    <script>
        // Monthly Trends Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthly_data, 'month')); ?>,
                datasets: [{
                    label: 'Total Tests',
                    data: <?php echo json_encode(array_column($monthly_data, 'test_count')); ?>,
                    borderColor: '#2c5aa0',
                    backgroundColor: 'rgba(44, 90, 160, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Completed Tests',
                    data: <?php echo json_encode(array_column($monthly_data, 'completed_count')); ?>,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Status Distribution Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Approved', 'Completed'],
                datasets: [{
                    data: [
                        <?php echo $stats['pending_tests']; ?>,
                        <?php echo $stats['approved_tests']; ?>,
                        <?php echo $stats['completed_tests']; ?>
                    ],
                    backgroundColor: [
                        '#f59e0b',
                        '#3b82f6',
                        '#10b981'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        function exportReport(format, dataType = 'summary') {
            if (format === 'pdf') {
                window.open('export-pdf.php?type=' + dataType, '_blank');
            } else {
                window.open('export.php?type=' + format + '&data=' + dataType, '_blank');
            }
        }

        function printReport() {
            window.print();
        }
    </script>
</body>
</html>