<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <div class="sidebar">
        <h3>Admin Panel</h3>
        <a href="#" class="active">Dashboard</a>
        <a href="#employees">Employees</a>
        <a href="#">Settings</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="d-flex flex-column flex-grow-1" style="height: 100vh; overflow-y: auto;">
        
        <header class="dashboard-header">
            <span class="fw-bold">Employee Management Workspace</span>
            <div class="user-profile-badge">Administrator</div>
        </header>

        <div class="main flex-grow-1">

            <div class="topbar mb-4">
                <h2>Welcome Back</h2>
                <p>Here is an overview of your workspace administration panel and personnel tracking modules.</p>
                
                <div class="row g-3 mt-2">
                    <?php
                    include "db.php";
                    
                    $count_res = $conn->query("SELECT COUNT(*) as total FROM employees");
                    $total_workers = $count_res ? $count_res->fetch_assoc()['total'] : 0;

                    $salary_res = $conn->query("SELECT SUM(salary) as total_sal FROM employees");
                    $row = $salary_res->fetch_assoc();

                    $salary_val = $row['total_sal'] ?? 0;
                    $monthly_outflow = $salary_val / 12;
                    ?>

                    <div class="col-md-4">
                        <div class="stat-card">
                            <span class="stat-label">Total Workforce</span>
                            <div class="stat-value" id="stat-total-workers"><?php echo $total_workers; ?></div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="stat-card">
                            <span class="stat-label">Monthly Outflow</span>
                            <div class="stat-value" id="stat-monthly-outflow">$<?php echo number_format($monthly_outflow, 2); ?></div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="stat-card">
                            <span class="stat-label">System Environment</span>
                            <div class="stat-value text-success" style="font-size: 1.5rem !important; padding-top: 0.35rem;">Operational</div>
                        </div>
                    </div>
                </div>
            </div>

            <section id="employees" class="mb-5">
                <div class="section-header d-flex justify-content-between align-items-center mb-3">
                    <h3>Employees Registry</h3>
                    <button class="btn btn-primary btn-sm px-3 py-2 fw-semibold" 
                        data-bs-toggle="modal"
                        data-bs-target="#addEmployee">
                        + Add Employee
                    </button>
                </div>

                <div class="table-container">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Salary</th>
                                <th class="text-center" style="width: 160px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="employee-table-body">
                            <?php
                            $query = "SELECT * FROM employees ORDER BY id DESC";
                            $result = $conn->query($query);

                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='fw-semibold text-secondary'>#" . htmlspecialchars($row['id']) . "</td>";
                                    echo "<td class='fw-semibold'>" . htmlspecialchars($row['name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                    echo "<td><span class='badge bg-light text-dark border px-2 py-1.5'>" . htmlspecialchars($row['department']) . "</span></td>";
                                    echo "<td class='fw-semibold'>$" . number_format($row['salary'], 2) . "</td>";
                                    echo "<td class='text-center'>
                                            <button class='btn btn-warning btn-sm me-1 edit-btn fw-semibold px-2'
                                                data-id='" . $row['id'] . "'
                                                data-name='" . htmlspecialchars($row['name'], ENT_QUOTES) . "'
                                                data-email='" . htmlspecialchars($row['email'], ENT_QUOTES) . "'
                                                data-department='" . htmlspecialchars($row['department'], ENT_QUOTES) . "'
                                                data-salary='" . $row['salary'] . "'
                                                data-bs-toggle='modal'
                                                data-bs-target='#editEmployee'>
                                                Edit
                                            </button>
                                            <button class='btn btn-danger btn-sm delete-btn fw-semibold px-2' data-id='" . $row['id'] . "'>
                                                Delete
                                            </button>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center text-muted py-4'>No employee records found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </div>

        <footer class="site-footer">
            <p>&copy; <?php echo date("Y"); ?> EmployeeHub Intranet System. All rights reserved.</p>
        </footer>

    </div>
</div>

<div class="modal fade" id="addEmployee" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="addEmployeeForm">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label">Employee Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Jane Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="jane@company.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" placeholder="Engineering" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Annual Salary ($)</label>
                        <input type="number" name="salary" class="form-control" placeholder="85000" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3">Save Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editEmployee" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="editEmployeeForm">
                <div class="modal-header">
                    <h5 class="modal-title">Update Employee Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <input type="hidden" name="id" id="update_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Employee Name</label>
                        <input type="text" name="name" id="update_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" id="update_email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" id="update_department" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Annual Salary ($)</label>
                        <input type="number" name="salary" id="update_salary" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3">Apply Updates</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</body>
</html>