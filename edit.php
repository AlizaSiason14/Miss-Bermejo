<?php
// edit.php - Update an existing book record
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php?status=error");
    exit;
}

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $year_published = trim($_POST['year_published'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');

    if ($title === '' || $author === '' || $category === '' || $publisher === '' || $year_published === '' || $quantity === '') {
        $error = 'All fields are required.';
    } elseif (!is_numeric($year_published) || !is_numeric($quantity)) {
        $error = 'Year Published and Quantity must be valid numbers.';
    } else {
        $stmt = mysqli_prepare(
            $connection,
            "UPDATE books SET title = ?, author = ?, category = ?, publisher = ?, year_published = ?, quantity = ? WHERE book_id = ?"
        );
        $yearInt = (int)$year_published;
        $qtyInt = (int)$quantity;
        mysqli_stmt_bind_param($stmt, "ssssiii", $title, $author, $category, $publisher, $yearInt, $qtyInt, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header("Location: index.php?status=updated");
            exit;
        } else {
            $error = 'Failed to update book record: ' . mysqli_error($connection);
            mysqli_stmt_close($stmt);
        }
    }
} else {
    // Load existing record
    $stmt = mysqli_prepare($connection, "SELECT * FROM books WHERE book_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $book = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$book) {
        mysqli_close($connection);
        header("Location: index.php?status=error");
        exit;
    }

    $title = $book['title'];
    $author = $book['author'];
    $category = $book['category'];
    $publisher = $book['publisher'];
    $year_published = $book['year_published'];
    $quantity = $book['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book - Library Book Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container" style="max-width: 650px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-4">Edit Book #<?php echo $id; ?></h3>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="edit.php?id=<?php echo $id; ?>">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="author" class="form-label">Author</label>
                    <input type="text" class="form-control" id="author" name="author" value="<?php echo htmlspecialchars($author); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <input type="text" class="form-control" id="category" name="category" value="<?php echo htmlspecialchars($category); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="publisher" class="form-label">Publisher</label>
                    <input type="text" class="form-control" id="publisher" name="publisher" value="<?php echo htmlspecialchars($publisher); ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="year_published" class="form-label">Year Published</label>
                        <input type="number" class="form-control" id="year_published" name="year_published" min="1000" max="2099" value="<?php echo htmlspecialchars($year_published); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="0" value="<?php echo htmlspecialchars($quantity); ?>" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-warning">Update Book</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
