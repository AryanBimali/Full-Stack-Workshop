<?php

require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Get course ID
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get existing course
$stmt = $pdo->prepare(
    "SELECT CourseID, Title, Description, Image, AltText,
            Category, Level, DurationWeeks
     FROM wp_Courses
     WHERE CourseID = :id"
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Record not found.');
}


// Existing course values
$errors = [];

$title = $course['Title'];
$description = $course['Description'];
$image = $course['Image'];
$altText = $course['AltText'];
$category = $course['Category'];
$level = $course['Level'];
$duration = $course['DurationWeeks'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form values
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $altText = trim($_POST['altText'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $duration = $_POST['duration'] ?? '';

    // Validate title
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must not exceed 100 characters.';
    }

    // Validate description
    if (mb_strlen($description) > 65535) {
        $errors[] = 'Description is too long.';
    }

    // Validate image
    if (mb_strlen($image) > 255) {
        $errors[] = 'Image path must not exceed 255 characters.';
    }

    // Validate alt text
    if (mb_strlen($altText) > 150) {
        $errors[] = 'Alt text must not exceed 150 characters.';
    }

    // Validate category
    if (mb_strlen($category) > 150) {
        $errors[] = 'Category must not exceed 150 characters.';
    }

    // Validate level
    if (mb_strlen($level) > 50) {
        $errors[] = 'Level must not exceed 50 characters.';
    }

    // Validate duration
    if ($duration !== '') {

        $durationNumber = filter_var(
            $duration,
            FILTER_VALIDATE_INT
        );

        if ($durationNumber === false || $durationNumber < 1) {
            $errors[] = 'Duration must be a positive whole number.';
        }

    } else {
        $durationNumber = null;
    }

    // Image upload settings
    $maxSize = 2 * 1024 * 1024; // 2 MB

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            // Check the real file type
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {

        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;

        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // 3. Save to the database.
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                "UPDATE wp_Courses SET
                    Title = :title,
                    Description = :description,
                    Image = COALESCE(:thumbnail, Image),
                    AltText = :altText,
                    Category = :category,
                    Level = :level,
                    DurationWeeks = :duration
                 WHERE CourseID = :id"
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'thumbnail' => $thumbnailFile,
                'altText' => $altText,
                'category' => $category,
                'level' => $level,
                'duration' => $durationNumber,
                'id' => $id
            ]);

            // Delete old image after successful update
            if ($thumbnailFile !== null && !empty($course['Image'])) {

                $oldPath = __DIR__ . '/uploads/' . basename($course['Image']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove newly uploaded image if database saving fails
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Course - EduFlow</title>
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

            <h2>Edit Course</h2>

            <?php if ($errors): ?>

                <ul class="errors">

                    <?php foreach ($errors as $error): ?>

                        <li><?= htmlspecialchars($error) ?></li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>


            <form method="post" enctype="multipart/form-data">

                <label for="title">Course Title</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="100"
                    value="<?= htmlspecialchars($title) ?>"
                    required
                >


                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                ><?= htmlspecialchars($description ?? '') ?></textarea>


                <label for="image">Image Path</label>

                <input
                    type="text"
                    id="image"
                    name="image"
                    maxlength="255"
                    value="<?= htmlspecialchars($image ?? '') ?>"
                >


                <label for="altText">Alt Text</label>

                <input
                    type="text"
                    id="altText"
                    name="altText"
                    maxlength="150"
                    value="<?= htmlspecialchars($altText ?? '') ?>"
                >


                <label for="category">Category</label>

                <input
                    type="text"
                    id="category"
                    name="category"
                    maxlength="150"
                    value="<?= htmlspecialchars($category ?? '') ?>"
                >


                <label for="level">Level</label>

                <select id="level" name="level">

                    <option value="">-- Choose Level --</option>

                    <option value="Beginner"
                        <?= $level === 'Beginner' ? 'selected' : '' ?>>
                        Beginner
                    </option>

                    <option value="Intermediate"
                        <?= $level === 'Intermediate' ? 'selected' : '' ?>>
                        Intermediate
                    </option>

                    <option value="Advanced"
                        <?= $level === 'Advanced' ? 'selected' : '' ?>>
                        Advanced
                    </option>

                </select>


                <label for="duration">Duration (Weeks)</label>

                <input
                    type="number"
                    id="duration"
                    name="duration"
                    min="1"
                    step="1"
                    value="<?= htmlspecialchars((string) $duration) ?>"
                >


                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>

                <input
                    type="file"
                    id="file"
                    name="file"
                    accept="image/jpeg,image/png,image/webp"
                >


                <button type="submit">Save changes</button>

            </form>

        </section>

    </main>

    <footer>

        <p>&copy; 2026 EduFlow. All rights reserved.</p>

    </footer>

</body>

</html>