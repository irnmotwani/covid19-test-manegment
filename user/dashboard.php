<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get user info
$user_query = "SELECT * FROM users WHERE id = :user_id";
$user_stmt = $db->prepare($user_query);
$user_stmt->bindParam(':user_id', $_SESSION['user_id']);
$user_stmt->execute();
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

// Get user's test requests
$tests_query = "SELECT tr.*, h.name as hospital_name, trs.result, trs.tested_date 
                FROM test_requests tr 
                LEFT JOIN hospitals h ON tr.hospital_id = h.id 
                LEFT JOIN test_results trs ON tr.id = trs.test_request_id 
                WHERE tr.user_id = :user_id 
                ORDER BY tr.created_at DESC";
$tests_stmt = $db->prepare($tests_query);
$tests_stmt->bindParam(':user_id', $_SESSION['user_id']);
$tests_stmt->execute();
$tests = $tests_stmt->fetchAll(PDO::FETCH_ASSOC);

// Count statistics
$stats_query = "SELECT 
    COUNT(*) as total_tests,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_tests,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_tests
    FROM test_requests WHERE user_id = :user_id";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->bindParam(':user_id', $_SESSION['user_id']);
$stats_stmt->execute();
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - COVID-19 Test Management</title>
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
                <li><a href="../index.php">Home</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="book-test.php">Book Test</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="dashboard">
        <div class="dashboard-header">
            <h1>Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!</h1>
            <p>Manage your COVID-19 tests and view results</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-vial total"></i>
                <h3><?php echo $stats['total_tests']; ?></h3>
                <p>Total Tests</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-clock pending"></i>
                <h3><?php echo $stats['pending_tests']; ?></h3>
                <p>Pending Tests</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle completed"></i>
                <h3><?php echo $stats['completed_tests']; ?></h3>
                <p>Completed Tests</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-plus-circle approved"></i>
                <a href="book-test.php" class="btn" style="text-decoration: none; display: inline-block; margin-top: 1rem;">Book New Test</a>
            </div>
        </div>

        <div class="table-container">
            <h2 style="padding: 1.5rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">My Test Requests</h2>
            <?php if (count($tests) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Test ID</th>
                            <th>Test Type</th>
                            <th>Date Requested</th>
                            <th>Status</th>
                            <th>Hospital</th>
                            <th>Result</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tests as $test): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($test['test_id']); ?></td>
                                <td><?php echo htmlspecialchars($test['test_type']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($test['created_at'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($test['status']); ?>">
                                        <?php echo $test['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo $test['hospital_name'] ? htmlspecialchars($test['hospital_name']) : 'Not Assigned'; ?></td>
                                <td>
                                    <?php if ($test['result']): ?>
                                        <span class="status-badge <?php echo $test['result'] == 'Positive' ? 'status-cancelled' : 'status-approved'; ?>">
                                            <?php echo $test['result']; ?>
                                        </span>
                                    <?php else: ?>
                                        Pending
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="test-details.php?id=<?php echo $test['id']; ?>" class="btn" style="padding: 0.5rem 1rem; font-size: 0.875rem;">View Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="padding: 2rem; text-align: center;">
                    <p>No test requests found. <a href="book-test.php" style="color: #2c5aa0;">Book your first test</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>