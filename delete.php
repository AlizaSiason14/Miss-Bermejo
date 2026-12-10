<?php
// delete.php - Delete a book record
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    mysqli_close($connection);
    header("Location: index.php?status=error");
    exit;
}

$stmt = mysqli_prepare($connection, "DELETE FROM books WHERE book_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($connection);
    header("Location: index.php?status=deleted");
    exit;
} else {
    mysqli_stmt_close($stmt);
    mysqli_close($connection);
    header("Location: index.php?status=error");
    exit;
}
?>
