<?php

require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Get course ID
$id = filter_var(
    $_GET['id'] ?? $_POST['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get course details
$stmt = $pdo->prepare(
    "SELECT CourseID, Title, Image
     FROM wp_Courses
     WHERE CourseID = :id"
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Record not found.');
}


// Delete only after confirmation through POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $del = $pdo->prepare(
            "DELETE FROM wp_Courses
             WHERE CourseID = :id"
        );

        $del->execute(['id' => $id]);

        // Delete the uploaded image file after deleting the record
        if (!empty($course['Image'])) {

            $path = __DIR__ . '/uploads/' . basename($course['Image']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'The course could not be deleted. Please try again.';
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Course - EduFlow</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>

        <h1>EduFlow</h1>

        <p>Your Journey Towards Knowledge Starts Here.</p>

        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#courses">Courses</a></li>
                <li><a href="index.php#resources">Resources</a></li>
                <li><a href="index.php#multimedia">Multimedia</a></li>
                <li><a href="index.php#aside">Learn More</a></li>
                <li><a href="index.php#footer">About Us</a></li>
                <li><a href="add.php">Add Course</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>

    </header>

    <main>

        <section>

            <h2>Delete Course</h2>

            <?php if (isset($error)): ?>

                <p><?= htmlspecialchars($error) ?></p>

            <?php endif; ?>

            <p>
                Are you sure you want to delete
                <strong><?= htmlspecialchars($course['Title']) ?></strong>?
            </p>

            <form method="post">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $course['CourseID'] ?>"
                >

                <button type="submit">Yes, Delete</button>

                <a href="index.php">Cancel</a>

            </form>

        </section>

    </main>

    <footer>

        <p>&copy; 2026 EduFlow. All rights reserved.</p>

    </footer>

</body>

</html>