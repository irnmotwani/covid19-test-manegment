<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get all test requests
$query = "SELECT tr.*, u.full_name, u.email, u.phone, h.name as hospital_name 
          FROM test_requests tr 
          JOIN users u ON tr.user_id = u.id 
          LEFT JOIN hospitals h ON tr.hospital_id = h.id 
          ORDER BY tr.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Test Requests - COVID-19 Test Management</title>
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
            <h1><i class="fas fa-clipboard-list"></i> All Test Requests</h1>
            <p>Manage and track all COVID-19 test requests</p>
        </div>

        <!-- Search and Filter -->
        <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
            <div style="display: grid; grid-template-columns: 1fr auto auto; gap: 1rem; align-items: center;">
                <input type="text" id="search" placeholder="Search by Test ID, Name, or Email..." style="padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px;">
                <select id="statusFilter" style="padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px;">
                    <option value="">All Status</option>
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Sample Collected">Sample Collected</option>
                    <option value="Testing">Testing</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
                <div style="display: flex; gap: 0.5rem;">
                    <button onclick="exportData('csv')" class="btn" style="padding: 0.75rem 1rem;">
                        <i class="fas fa-file-csv"></i> CSV
                    </button>
                    <button onclick="exportData('excel')" class="btn btn-secondary" style="padding: 0.75rem 1rem;">
                        <i class="fas fa-file-excel"></i> Excel
                    </button>
                </div>
            </div>
        </div>

        <div class="table-container">
            <h2 style="padding: 1.5rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                Test Requests (<?php echo count($requests); ?> total)
            </h2>
            <?php if (count($requests) > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="table" id="requestsTable">
                        <thead>
                            <tr>
                                <th>Test ID</th>
                                <th>Patient Details</th>
                                <th>Test Type</th>
                                <th>Request Date</th>
                                <th>Preferred Date</th>
                                <th>Status</th>
                                <th>Hospital</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requests as $request): ?>
                                <tr>
                                    <td>
                                        <strong style="color: #2c5aa0;"><?php echo htmlspecialchars($request['test_id']); ?></strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($request['full_name']); ?></strong><br>
                                            <small style="color: #6b7280;"><?php echo htmlspecialchars($request['email']); ?></small><br>
                                            <small style="color: #6b7280;"><?php echo htmlspecialchars($request['phone']); ?></small>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($request['test_type']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($request['created_at'])); ?></td>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($request['preferred_date'])); ?><br>
                                        <small style="color: #6b7280;"><?php echo date('h:i A', strtotime($request['preferred_time'])); ?></small>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                                            <?php echo $request['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($request['hospital_name']): ?>
                                            <small><?php echo htmlspecialchars($request['hospital_name']); ?></small>
                                        <?php else: ?>
                                            <span style="color: #6b7280; font-style: italic;">Not Assigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                            <a href="manage-request.php?id=<?php echo $request['id']; ?>" 
                                               class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; text-decoration: none;">
                                                <i class="fas fa-edit"></i> Manage
                                            </a>
                                            <?php if ($request['status'] == 'Completed'): ?>
                                                <a href="view-result.php?id=<?php echo $request['id']; ?>" 
                                                   class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; text-decoration: none;">
                                                    <i class="fas fa-eye"></i> Result
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="padding: 3rem; text-align: center;">
                    <i class="fas fa-clipboard-list" style="font-size: 4rem; color: #6b7280; margin-bottom: 1rem;"></i>
                    <h3 style="color: #6b7280;">No Test Requests Found</h3>
                    <p style="color: #6b7280;">No test requests have been submitted yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('search').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            filterTable(searchTerm, statusFilter);
        });

        document.getElementById('statusFilter').addEventListener('change', function() {
            const searchTerm = document.getElementById('search').value.toLowerCase();
            const statusFilter = this.value;
            filterTable(searchTerm, statusFilter);
        });

        function filterTable(searchTerm, statusFilter) {
            const tableRows = document.querySelectorAll('#requestsTable tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const statusCell = row.querySelector('.status-badge').textContent;
                
                const matchesSearch = text.includes(searchTerm);
                const matchesStatus = !statusFilter || statusCell === statusFilter;
                
                if (matchesSearch && matchesStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function exportData(format) {
            // Use server-side export
            window.open('export.php?type=' + format + '&data=requests', '_blank');
        }
    </script>
</body>
</html>