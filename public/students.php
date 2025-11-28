<?php
$page_title = 'All Students';
require_once '../includes/header.php';

// Handle delete action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_query = "DELETE FROM students WHERE id = $id";
    if (mysqli_query($conn, $delete_query)) {
        $success = "Student deleted successfully!";
    } else {
        $error = "Failed to delete student.";
    }
}

// Get all students
$query = "SELECT * FROM students ORDER BY date_created DESC";
$result = mysqli_query($conn, $query);
?>

<?php if (isset($success)): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="table-container">
    <div class="table-header">
        <h2>All Students (<?php echo mysqli_num_rows($result); ?>)</h2>
        <div class="table-actions">
            <a href="add_student.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Student
            </a>
        </div>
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
                    <th>Date Added</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($student = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $student['id']; ?></td>
                            <td><?php echo htmlspecialchars($student['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo htmlspecialchars($student['program']); ?></td>
                            <td><span class="badge badge-primary"><?php echo $student['admission_year']; ?></span></td>
                            <td><span class="badge badge-success"><?php echo $student['level']; ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($student['date_created'])); ?></td>
                            <td>
                                <a href="view_student.php?id=<?php echo $student['id']; ?>" class="btn btn-primary btn-sm" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="generate_letter.php?id=<?php echo $student['id']; ?>" class="btn btn-success btn-sm" title="Generate PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <a href="?delete=<?php echo $student['id']; ?>" class="btn btn-danger btn-sm btn-delete" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #999;">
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
