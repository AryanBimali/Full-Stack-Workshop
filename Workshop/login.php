<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([trim($_POST['username'] ?? '')]);

    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - EduFlow</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>

        <h1>EduFlow</h1>

        <p>Your Journey Towards Knowledge Starts Here.</p>

        <nav>

            <a href="index.php">Home</a>
            <a href="index.php#courses">Courses</a>
            <a href="index.php#resources">Resources</a>
            <a href="index.php#multimedia">Multimedia</a>
            <a href="index.php#aside">Learn More</a>
            <a href="index.php#footer">About Us</a>
            <a href="add.php">Add Course</a>

        </nav>

    </header>

    <?php if ($error): ?>

        <p><?= htmlspecialchars($error) ?></p>

    <?php endif; ?>

    <form method="post">

        <input
            type="text"
            name="username"
            placeholder="Username"
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
        >

        <button type="submit">Login</button>

    </form>

    <footer>

        <p>&copy; 2026 EduFlow. All rights reserved.</p>

    </footer>

</body>

</html>