<?php

require_once 'functions.php';

$featuredCourses = [

[
    "title" => "Web Development",
    "description" => "HTML, CSS, JavaScript and Responsive Design.",
    "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=500",
    "alt" => "Web Development",
    "category" => [
        "Level" => "Beginner",
        "Length" => "6 weeks"
    ]
],

[
    "title" => "Artificial Intelligence",
    "description" => "Machine Learning and AI applications.",
    "image" => "https://images.unsplash.com/photo-1677442136019-21780ecad995?w=500",
    "alt" => "Artificial Intelligence",
    "category" => [
        "Level" => "Intermediate",
        "Length" => "8 weeks"
    ]
],

[
    "title" => "Cyber Security",
    "description" => "Protect systems and networks securely.",
    "image" => "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=500",
    "alt" => "Cyber Security",
    "category" => [
        "Level" => "Beginner",
        "Length" => "5 weeks"
    ]
]

];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TECHVERSE</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<header>
    <h1><i class="fa-solid fa-laptop-code"></i> TECHVERSE</h1>
    <p>Explore • Learn • Innovate</p>
</header>

<nav>
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#resources">Resources</a>
    <a href="#media">Media</a>
    <a href="#about">About</a>
</nav>

<section class="hero" id="home">

<div class="hero-content">

<h2>Master Future Technologies</h2>

<p>
Learn programming, AI, cybersecurity and digital skills
from industry-leading resources.
</p>

<a href="#courses" class="btn">
Start Learning
</a>

</div>

<img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=700"
alt="Technology">

</section>

<section id="courses">

<h2>Popular Learning Tracks</h2>

<div class="cards">

<?php foreach($featuredCourses as $course): ?>

<article class="card">

<img src="<?= $course['image']; ?>"
alt="<?= $course['alt']; ?>">

<h3><?= $course['title']; ?></h3>

<p><?= $course['description']; ?></p>

<p>
<strong>Level:</strong>
<?= $course['category']['Level']; ?>
</p>

<p>
<strong>Duration:</strong>
<?= $course['category']['Length']; ?>
</p>

</article>

<?php endforeach; ?>

</div>

</section>

<section>

<h2>Beginner Courses</h2>

<div class="cards">

<?php foreach($beginnerCourses as $course): ?>

<article class="card">

<h3><?= $course['title']; ?></h3>

<p><?= $course['description']; ?></p>

</article>

<?php endforeach; ?>

</div>

</section>

<section>

<h2>Course At A Glance</h2>

<ul>

<?php foreach($courseSummaries as $summary): ?>
<li><?= $summary; ?></li>
<?php endforeach; ?>

</ul>

<p>
<strong>Total Study Time:</strong>
<?= $totalWeeks; ?> weeks
</p>

</section>

<section id="resources">

<h2>Learning Resources</h2>

<div class="resource-container">

<article>

<h3>Recommended Platforms</h3>

<ul>
<li>W3Schools</li>
<li>Coursera</li>
<li>GeeksforGeeks</li>
<li>freeCodeCamp</li>
</ul>

</article>

<aside>

<h3>Technology Tip</h3>

<p>
Practice coding daily. Even 30 minutes of coding
every day can significantly improve your skills.
</p>

</aside>

</div>

</section>

<section id="media">

<h2>Digital Learning Media</h2>

<div class="media-container">

<div class="media-box">

<h3>Educational Video</h3>

<video controls width="100%">

<source
src="./media/education.mp4" 
type="video/mp4">

</video>

</div>

<div class="media-box">

<h3>Audio Learning</h3>

<audio controls>

<source
src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
type="audio/mpeg">

</audio>

</div>

</div>

</section>

<section id="about">

<h2>About TECHVERSE</h2>

<p>
TECHVERSE is a digital learning platform focused on helping
students develop practical technology skills.
</p>

</section>

<footer>

<h3>TECHVERSE</h3>

<p>Explore • Learn • Innovate</p>

<p>© 2026 TECHVERSE. All Rights Reserved.</p>

</footer>

</body>
</html>