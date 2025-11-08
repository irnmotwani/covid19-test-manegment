<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Handle add hospital
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_hospital'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];
    
    $insert_query = "INSERT INTO hospitals (name, address, phone, email, city, state, pincode) 
                     VALUES (:name, :address, :phone, :email, :city, :state, :pincode)";
    $insert_stmt = $db->prepare($insert_query);
    $insert_stmt->bindParam(':name', $name);
    $insert_stmt->bindParam(':address', $address);
    $insert_stmt->bindParam(':phone', $phone);
    $insert_stmt->bindParam(':email', $email);
    $insert_stmt->bindParam(':city', $city);
    $insert_stmt->bindParam(':state', $state);
    $insert_stmt->bindParam(':pincode', $pincode);
    
    if ($insert_stmt->execute()) {
        $success = "Hospital added successfully!";
    } else {
        $error = "Failed to add hospital!";
    }
}

// Get all hospitals
$hospitals_query = "SELECT h.*, 
                    COUNT(tr.id) as total_tests,
                    COUNT(CASE WHEN tr.status = 'Completed' THEN 1 END) as completed_tests
                    FROM hospitals h 
                    LEFT JOIN test_requests tr ON h.id = tr.hospital_id 
                    GROUP BY h.id 
                    ORDER BY h.name";
$hospitals_stmt = $db->prepare($hospitals_query);
$hospitals_stmt->execute();
$hospitals = $hospitals_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospitals - COVID-19 Test Management</title>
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
            <h1><i class="fas fa-hospital"></i> Hospital Management</h1>
            <p>Manage hospitals and medical facilities</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Add Hospital Form -->
        <div class="table-container" style="margin-bottom: 2rem;">
            <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <i class="fas fa-plus"></i> Add New Hospital
            </h3>
            <div style="padding: 1.5rem;">
                <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label for="name">Hospital Name:</label>
                        <input type="text" name="name" id="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone:</label>
                        <input type="tel" name="phone" id="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email">
                    </div>
                    
                    <div class="form-group">
                        <label for="city">City:</label>
                        <input type="text" name="city" id="city" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="state">State:</label>
                        <input type="text" name="state" id="state" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="pincode">Pincode:</label>
                        <input type="text" name="pincode" id="pincode" required>
                    </div>
                    
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label for="address">Address:</label>
                        <textarea name="address" id="address" rows="3" required></textarea>
                    </div>
                    
                    <div style="grid-column: 1 / -1;">
                        <button type="submit" name="add_hospital" class="btn">
                            <i class="fas fa-plus"></i> Add Hospital
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Hospitals List -->
        <div class="table-container">
            <h2 style="padding: 1.5rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                Registered Hospitals (<?php echo count($hospitals); ?> total)
            </h2>
            <?php if (count($hospitals) > 0): ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(400px, 1fr)); gap: 1.5rem; padding: 1.5rem;">
                    <?php foreach ($hospitals as $hospital): ?>
                        <div style="background: white; border: 2px solid #e5e7eb; border-radius: 10px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                            <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 1rem;">
                                <div style="flex: 1;">
                                    <h3 style="color: #2c5aa0; margin: 0 0 0.5rem 0; font-size: 1.2rem;">
                                        <i class="fas fa-hospital"></i> <?php echo htmlspecialchars($hospital['name']); ?>
                                    </h3>
                                    <div style="display: flex; gap: 1rem; margin-bottom: 0.5rem;">
                                        <span class="status-badge status-approved"><?php echo $hospital['total_tests']; ?> Tests</span>
                                        <span class="status-badge status-completed"><?php echo $hospital['completed_tests']; ?> Completed</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div style="margin-bottom: 1rem;">
                                <p style="margin: 0.25rem 0; color: #6b7280;">
                                    <i class="fas fa-map-marker-alt" style="width: 16px;"></i> 
                                    <?php echo htmlspecialchars($hospital['address']); ?>
                                </p>
                                <p style="margin: 0.25rem 0; color: #6b7280;">
                                    <i class="fas fa-city" style="width: 16px;"></i> 
                                    <?php echo htmlspecialchars($hospital['city']); ?>, <?php echo htmlspecialchars($hospital['state']); ?> - <?php echo htmlspecialchars($hospital['pincode']); ?>
                                </p>
                                <p style="margin: 0.25rem 0; color: #6b7280;">
                                    <i class="fas fa-phone" style="width: 16px;"></i> 
                                    <?php echo htmlspecialchars($hospital['phone']); ?>
                                </p>
                                <?php if ($hospital['email']): ?>
                                    <p style="margin: 0.25rem 0; color: #6b7280;">
                                        <i class="fas fa-envelope" style="width: 16px;"></i> 
                                        <?php echo htmlspecialchars($hospital['email']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                <button onclick="viewHospitalTests(<?php echo $hospital['id']; ?>)" 
                                        class="btn" style="padding: 0.5rem 1rem; font-size: 0.875rem; flex: 1;">
                                    <i class="fas fa-eye"></i> View Tests
                                </button>
                                <button onclick="editHospital(<?php echo $hospital['id']; ?>)" 
                                        class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="padding: 3rem; text-align: center;">
                    <i class="fas fa-hospital" style="font-size: 4rem; color: #6b7280; margin-bottom: 1rem;"></i>
                    <h3 style="color: #6b7280;">No Hospitals Found</h3>
                    <p style="color: #6b7280;">Add hospitals to start assigning tests.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function viewHospitalTests(hospitalId) {
            window.location.href = 'hospital-tests.php?hospital_id=' + hospitalId;
        }

        function editHospital(hospitalId) {
            // For now, just show an alert. You can implement edit functionality later
            alert('Edit functionality will be implemented. Hospital ID: ' + hospitalId);
        }

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#ef4444';
                } else {
                    field.style.borderColor = '#e5e7eb';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    </script>
</body>
</html>