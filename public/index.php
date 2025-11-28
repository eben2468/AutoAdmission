<?php
$page_title = 'Dashboard';
require_once '../includes/header.php';

// Get statistics
$total_students_query = "SELECT COUNT(*) as total FROM students";
$total_students = mysqli_fetch_assoc(mysqli_query($conn, $total_students_query))['total'];

$recent_students_query = "SELECT COUNT(*) as recent FROM students WHERE date_created >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
$recent_students = mysqli_fetch_assoc(mysqli_query($conn, $recent_students_query))['recent'];

$programs_query = "SELECT COUNT(DISTINCT program) as programs FROM students";
$total_programs = mysqli_fetch_assoc(mysqli_query($conn, $programs_query))['programs'];

// Get recent students
$recent_query = "SELECT * FROM students ORDER BY date_created DESC LIMIT 5";
$recent_result = mysqli_query($conn, $recent_query);
?>

<div class="dashboard-cards">
    <div class="card stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_students; ?></h3>
            <p>Total Students</p>
        </div>
    </div>

    <div class="card stat-card">
        <div class="stat-icon green">
            <i class="fas fa-user-check"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $recent_students; ?></h3>
            <p>New This Month</p>
        </div>
    </div>

    <div class="card stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-book"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_programs; ?></h3>
            <p>Programs</p>
        </div>
    </div>

    <div class="card stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-file-pdf"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_students; ?></h3>
            <p>Letters Generated</p>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h2>Recent Students</h2>
        <a href="students.php" class="btn btn-primary btn-sm">
            <i class="fas fa-eye"></i> View All
        </a>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Program</th>
                    <th>Year</th>
                    <th>Level</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($recent_result) > 0): ?>
                    <?php while ($student = mysqli_fetch_assoc($recent_result)): ?>
                        <tr>
                            <td><?php echo $student['id']; ?></td>
                            <td><?php echo htmlspecialchars($student['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo htmlspecialchars($student['program']); ?></td>
                            <td><span class="badge badge-primary"><?php echo $student['admission_year']; ?></span></td>
                            <td><span class="badge badge-success"><?php echo $student['level']; ?></span></td>
                            <td>
                                <a href="view_student.php?id=<?php echo $student['id']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="generate_letter.php?id=<?php echo $student['id']; ?>" class="btn btn-success btn-sm">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #999;">
                            <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
                            No students found. <a href="add_student.php">Add your first student</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
