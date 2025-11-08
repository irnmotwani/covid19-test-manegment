<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total_requests,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_requests,
    SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved_requests,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_requests
    FROM test_requests";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->execute();
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

// Get recent test requests
$requests_query = "SELECT tr.*, u.full_name, u.email, u.phone 
                   FROM test_requests tr 
                   JOIN users u ON tr.user_id = u.id 
                   ORDER BY tr.created_at DESC 
                   LIMIT 10";
$requests_stmt = $db->prepare($requests_query);
$requests_stmt->execute();
$recent_requests = $requests_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - COVID-19 Test Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
            <h1>Admin Dashboard</h1>
            <p>Manage COVID-19 test requests and system operations</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-clipboard-list total"></i>
                <h3><?php echo $stats['total_requests']; ?></h3>
                <p>Total Requests</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-clock pending"></i>
                <h3><?php echo $stats['pending_requests']; ?></h3>
                <p>Pending Requests</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-check approved"></i>
                <h3><?php echo $stats['approved_requests']; ?></h3>
                <p>Approved Requests</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle completed"></i>
                <h3><?php echo $stats['completed_requests']; ?></h3>
                <p>Completed Tests</p>
            </div>
        </div>

        <div class="table-container">
            <h2 style="padding: 1.5rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">Recent Test Requests</h2>
            <?php if (count($recent_requests) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Test ID</th>
                            <th>Patient Name</th>
                            <th>Contact</th>
                            <th>Test Type</th>
                            <th>Preferred Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_requests as $request): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($request['test_id']); ?></td>
                                <td><?php echo htmlspecialchars($request['full_name']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($request['email']); ?><br>
                                    <small><?php echo htmlspecialchars($request['phone']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($request['test_type']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($request['preferred_date'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                                        <?php echo $request['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="manage-request.php?id=<?php echo $request['id']; ?>" class="btn" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Manage</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="padding: 1rem; text-align: center;">
                    <a href="test-requests.php" class="btn btn-secondary">View All Requests</a>
                </div>
            <?php else: ?>
                <div style="padding: 2rem; text-align: center;">
                    <p>No test requests found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>