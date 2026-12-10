<?php
// index.php - Read & Display all book records
require_once 'db.php';

// Fetch all book records from the database
$sql = "SELECT * FROM books ORDER BY book_id ASC";
$result = mysqli_query($connection, $sql);

// Handle status messages from Create / Update / Delete
$status = $_GET['status'] ?? '';
$alertMessage = '';
$alertType = 'success';

if ($status === 'created') {
    $alertMessage = 'New book record added successfully!';
} elseif ($status === 'updated') {
    $alertMessage = 'Book record updated successfully!';
} elseif ($status === 'deleted') {
    $alertMessage = 'Book record deleted successfully!';
} elseif ($status === 'error') {
    $alertMessage = 'An error occurred while processing your request.';
    $alertType = 'danger';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Book Records</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Library Book Records</h2>
                <a href="create.php" class="btn btn-primary">+ Add New Book</a>
            </div>

            <?php if ($alertMessage !== ''): ?>
                <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($alertMessage); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Book ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Publisher</th>
                            <th>Year Published</th>
                            <th>Quantity</th>
                            <th class="text-center" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id = (int)$row['book_id'];
                                echo "<tr>";
                                echo "<td>" . $id . "</td>";
                                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['author']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['category']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['year_published']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
                                echo "<td class='text-center'>";
                                echo "<a href='edit.php?id=" . $id . "' class='btn btn-sm btn-warning me-1'>Edit</a>";
                                echo "<a href='delete.php?id=" . $id . "' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this book record?');\">Delete</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center text-muted py-4'>No book records found in library_db.</td></tr>";
                        }

                        // Close the database connection
                        mysqli_close($connection);
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
