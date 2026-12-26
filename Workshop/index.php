<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';


// Search and filter values for courses
$courseSearch = $_GET['search'] ?? '';
$level = $_GET['level'] ?? '';


// Get courses from database
$sql = "SELECT
            CourseID AS id,
            Title AS title,
            Description AS description,
            Image AS image,
            AltText AS alt,
            Category AS category,
            Level AS level,
            DurationWeeks AS length
        FROM wp_Courses
        WHERE 1=1";


// Search courses
if ($courseSearch !== '') {
    $sql .= " AND (Title LIKE :title
              OR Description LIKE :description
              OR Category LIKE :category)";
}


// Filter courses by level
if ($level !== '') {
    $sql .= " AND Level = :level";
}

$sql .= " ORDER BY CourseID DESC";

$stmt = $pdo->prepare($sql);

if ($courseSearch !== '') {
    $stmt->bindValue(':title', "%$courseSearch%");
    $stmt->bindValue(':description', "%$courseSearch%");
    $stmt->bindValue(':category', "%$courseSearch%");
}

if ($level !== '') {
    $stmt->bindValue(':level', $level);
}

$stmt->execute();

$courses = $stmt->fetchAll();


// Get beginner courses using SQL
$beginnerStmt = $pdo->prepare(
    "SELECT
        CourseID AS id,
        Title AS title,
        Description AS description,
        Image AS image,
        AltText AS alt,
        Category AS category,
        Level AS level,
        DurationWeeks AS length
    FROM wp_Courses
    WHERE Level = :level
    ORDER BY CourseID DESC"
);

$beginnerStmt->execute(['level' => 'Beginner']);

$beginnerCourses = $beginnerStmt->fetchAll();


// Course summaries
$courseSummaries = getCourseSummaries($courses);


// Calculate total study weeks using SQL
$totalStmt = $pdo->prepare(
    "SELECT COALESCE(SUM(DurationWeeks), 0) AS TotalWeeks
     FROM wp_Courses"
);

$totalStmt->execute();

$totalWeeks = $totalStmt->fetch()['TotalWeeks'];


// Resource search and pagination values
$search = trim($_GET['q'] ?? '');

$courseId = filter_var(
    $_GET['course'] ?? '',
    FILTER_VALIDATE_INT
);

$page = max(1, (int) ($_GET['page'] ?? 1));

$perPage = 10;


// Build resource search conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.ResourceTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = ' FROM wp_course_resources r';


// Count matching resources
$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));


// Fix an out-of-range page
$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;


// Get resources for the current page
$sql = 'SELECT
            r.CourseID,
            r.CourseName,
            r.ResourceTitle,
            r.ResourceType,
            r.ResourceURL'
     . $fromSql . $whereSql
     . ' ORDER BY r.CourseID DESC, r.ResourceTitle ASC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();


// Get courses for the resource filter dropdown
$coursesForFilter = $pdo->query(
    'SELECT CourseID, Title
     FROM wp_Courses
     ORDER BY Title'
)->fetchAll();

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduFlow</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>EduFlow</h1>
        <p>Your Journey Towards Knowledge Starts Here.</p>

        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#multimedia">Multimedia</a></li>
                <li><a href="#aside">Learn More</a></li>
                <li><a href="#footer">About Us</a></li>
                <li><a href="add.php">Add Course</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <section id="courses">

            <h2>Our Courses</h2>

            <p>Explore our beginner-friendly courses and develop essential technical skills.</p>

            <!-- Search and filter courses -->

            <form method="GET" action="index.php">

                <input
                    type="text"
                    name="search"
                    placeholder="Search courses..."
                    value="<?= htmlspecialchars($courseSearch) ?>"
                >

                <select name="level">

                    <option value="">All Levels</option>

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

                <button type="submit">Search</button>

                <a href="index.php">Reset</a>

            </form>

            <?php if (!$courses): ?>

                <p>No records found.</p>

            <?php endif; ?>

            <?php foreach ($courses as $course): ?>

                <article>

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <figure>

                        <?php
                        $imagePath = $course['image'] ?? '';

                        if ($imagePath !== '' && !str_contains($imagePath, '/')) {
                            $imagePath = 'uploads/' . $imagePath;
                        }
                        ?>

                        <img
                            src="<?= htmlspecialchars($imagePath) ?>"
                            alt="<?= htmlspecialchars($course["alt"] ?? '') ?>"
                            width="80"
                        >

                        <figcaption>
                            <?= htmlspecialchars($course["category"] ?? '') ?>
                        </figcaption>

                    </figure>

                    <p>
                        <?= htmlspecialchars($course["description"] ?? '') ?>
                    </p>

                    <a href="edit.php?id=<?= (int) $course['id'] ?>">Edit</a>

                    <a href="delete.php?id=<?= (int) $course['id'] ?>">Delete</a>

                </article>

            <?php endforeach; ?>

        </section>


        <section id="beginner">

            <h2>Beginner Courses</h2>

            <?php if (!$beginnerCourses): ?>

                <p>No records found.</p>

            <?php endif; ?>

            <?php foreach ($beginnerCourses as $course): ?>

                <article>

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <figure>

                        <?php
                        $imagePath = $course['image'] ?? '';

                        if ($imagePath !== '' && !str_contains($imagePath, '/')) {
                            $imagePath = 'uploads/' . $imagePath;
                        }
                        ?>

                        <img
                            src="<?= htmlspecialchars($imagePath) ?>"
                            alt="<?= htmlspecialchars($course["alt"] ?? '') ?>"
                            width="80"
                        >

                        <figcaption>
                            <?= htmlspecialchars($course["category"] ?? '') ?>
                        </figcaption>

                    </figure>

                    <p>
                        <?= htmlspecialchars($course["description"] ?? '') ?>
                    </p>

                    <a href="edit.php?id=<?= (int) $course['id'] ?>">Edit</a>

                    <a href="delete.php?id=<?= (int) $course['id'] ?>">Delete</a>

                </article>

            <?php endforeach; ?>

        </section>


        <section id="course-summary">

            <h2>Courses at a Glance</h2>

            <?php if (!$courseSummaries): ?>

                <p>No records found.</p>

            <?php else: ?>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= htmlspecialchars($summary) ?></li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

        </section>


        <section id="total-study">

            <h2>Total Study Time</h2>

            <p>
                Total study time:
                <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
            </p>

        </section>


        <section id="resources">

            <h2>Learning Resources</h2>

            <p>Access useful study materials to improve your knowledge and practice your skills.</p>

            <!-- Resource search and course filter -->

            <form method="GET" action="index.php#resources">

                <input
                    type="text"
                    name="q"
                    placeholder="Search resources..."
                    value="<?= htmlspecialchars($search) ?>"
                >

                <select name="course">

                    <option value="">All Courses</option>

                    <?php foreach ($coursesForFilter as $course): ?>

                        <option
                            value="<?= (int) $course['CourseID'] ?>"
                            <?= $courseId == $course['CourseID'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($course['Title']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit">Search</button>

                <a href="index.php#resources">Reset</a>

            </form>


            <?php if (!$resources): ?>

                <p>No records found.</p>

            <?php endif; ?>


            <div class="resource-grid">

                <?php foreach ($resources as $resource): ?>

                    <article>

                        <h3><?= htmlspecialchars($resource["ResourceTitle"]) ?></h3>

                        <p>
                            Course:
                            <?= htmlspecialchars($resource["CourseName"]) ?>
                        </p>

                        <p>
                            Type:
                            <?= htmlspecialchars($resource["ResourceType"] ?? '') ?>
                        </p>

                        <?php if (!empty($resource["ResourceURL"])): ?>

                            <a
                                href="<?= htmlspecialchars($resource["ResourceURL"], ENT_QUOTES, 'UTF-8') ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                View Resource
                            </a>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            </div>


            <!-- Resource pagination -->

            <div class="pagination">

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <a
                        href="?<?= htmlspecialchars(http_build_query([
                            'q' => $search,
                            'course' => $courseId ?: '',
                            'page' => $i
                        ])) ?>#resources"
                        <?= $page === $i ? 'aria-current="page"' : '' ?>
                    >
                        <?= $i ?>
                    </a>

                <?php endfor; ?>

            </div>

        </section>


        <section id="multimedia">

            <h2>Our Multimedia</h2>

            <p>Learn through educational videos and audio lessons.</p>

            <article>

                <h3>Video Learning</h3>

                <video controls>
                    <source src="video/demo_video.mp4" type="video/mp4">
                    Your browser does not support video.
                </video>

                <p>Watch educational tutorials to understand web development concepts.</p>

            </article>

            <article>

                <h3>Audio Learning</h3>

                <audio controls>
                    <source src="audio/demo_audio.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>

                <p>Listen to educational audio lessons and revise important concepts.</p>

            </article>

        </section>


        <aside id="aside">

            <h2>Learn More About Us</h2>

            <p>EduFlow is a student-focused learning platform designed to make education accessible and engaging.</p>

            <h3>Why Choose EduFlow?</h3>

            <ul>
                <li>Beginner-friendly learning materials</li>
                <li>Free educational resources</li>
                <li>Easy-to-understand tutorials</li>
                <li>Flexible learning opportunities</li>
            </ul>

            <h3>Study Tips</h3>

            <ul>
                <li>Set daily learning goals.</li>
                <li>Practice what you learn.</li>
                <li>Take regular breaks.</li>
                <li>Review your study materials.</li>
            </ul>

            <h3>Announcements</h3>

            <p>New learning resources and tutorials are added regularly. Stay connected and keep learning!</p>

        </aside>

    </main>


    <footer id="footer">

        <h2>About EduFlow</h2>

        <p>EduFlow aims to support students by providing useful educational resources and learning materials.</p>

        <p>Contact: info@eduflow.com</p>

        <p>&copy; 2026 EduFlow. All rights reserved.</p>

    </footer>

</body>

</html>