<?php

	require_once "functions.php";
	
	$courses = [
    [
        "title" => "Learn HTML",
        "description" => "Learn how to structure web pages using HTML elements, headings, paragraphs, links, images and forms.",
        "image" => "images/Html_Logo.png",
        "alt" => "HTML logo",
        "category" => "HTML - The foundation of web development.",
        "level" => "Beginner",
        "length" => "6 weeks"
    ],
    [
        "title" => "Learn CSS",
        "description" => "Discover how to style websites using colors, fonts, layouts, Flexbox, Grid and responsive design.",
        "image" => "images/Css_Logo.png",
        "alt" => "CSS logo",
        "category" => "CSS - Design and style beautiful websites.",
        "level" => "Intermediate",
        "length" => "8 weeks"
    ],
    [
        "title" => "Learn JavaScript",
        "description" => "Understand programming fundamentals and learn how to add interactive features to websites using JavaScript.",
        "image" => "images/Js_Logo.png",
        "alt" => "JavaScript logo",
        "category" => "JavaScript - Make websites interactive.",
        "level" => "Advanced",
        "length" => "5 weeks"
    ]
	];

	$beginnerCourses = getCoursesByLevel($courses, "Beginner");

	$courseSummaries = getCourseSummaries($courses);

	$totalWeeks = getTotalWeeks($courses);

	require_once "functions.php";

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
			</ul>
		</nav>
	</header>
	<main>

		<section id="courses">
			<h2>Our Courses</h2>
			<p>Explore our beginner-friendly courses and develop essential technical skills.</p>

			<?php foreach ($courses as $course): ?> 
				<article>
					<h3><?= $course["title"] ?></h3>
					<figure>
						<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" width = "80">
						<figcaption><?= $course["category"] ?></figcaption> 
					</figure>  
					<p><?= $course["description"] ?></p>					
				</article>
			<?php endforeach; ?>
		</section>

		<section id="beginner">
			<h2>Beginner Courses</h2>

			<?php foreach ($beginnerCourses as $course): ?>
				<article>
					<h3><?= $course["title"] ?></h3>
					<figure>
						<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" width="80">
						<figcaption><?= $course["category"] ?></figcaption>
					</figure>
					<p><?= $course["description"] ?></p>
				</article>
			<?php endforeach; ?>
		</section>

		<section id="course-summary">
			<h2>Courses at a Glance</h2>

			<ul>
				<?php foreach ($courseSummaries as $summary): ?>
					<li><?= $summary ?></li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section id="total-study">
			<h2>Total Study Time</h2>
			<p>Total study time: <?= formatDuration($totalWeeks) ?> </p>
		</section>

		<section id="resources">
			<h2>Learning Resources</h2>
			<p>Access useful study materials to improve your knowledge and practice your skills.</p>

			<article>
				<h3>Study Notes</h3>
				<p>Find organized notes covering important topics in web development and computer science.</p>
				<ul>
					<li>HTML Fundamentals</li>
					<li>CSS Properties and Selectors</li>
					<li>JavaScript Basics</li>
				</ul>
			</article>

			<article>
				<h3>Useful Learning Websites</h3>
				<p>Explore these websites for additional tutorials and documentation.</p>
				<ul>
					<li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
					<li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
					<li><a href="https://www.freecodecamp.org/" target="_blank">freeCodeCamp</a></li>
				</ul>
			</article>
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