<?php
$posts = [
    1 => [
        'title' => 'My Journey into PHP Development',
        'date' => 'October 26, 2023',
        'excerpt' => 'An introduction to my journey as a PHP developer, the challenges I faced, and the things I\'ve learned along the way.',
        'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. ...'
    ],
    2 => [
        'title' => 'Why I Love Laravel',
        'date' => 'November 15, 2023',
        'excerpt' => 'A deep dive into the Laravel framework and why it has become my go-to choice for building robust and scalable web applications.',
        'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. ...'
    ],
    3 => [
        'title' => 'The Power of React and Spring Boot',
        'date' => 'December 5, 2023',
        'excerpt' => 'Exploring the powerful combination of React for the frontend and Spring Boot for the backend in modern web development.',
        'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. ...'
    ],
    4 => [
        'title' => 'A Guide to Responsive Design',
        'date' => 'January 12, 2024',
        'excerpt' => 'In this post, I share my top tips for creating beautiful and functional responsive layouts that work on all devices.',
        'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. ...'
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Neraj Lal S</title>
    <link rel="icon" href="public/favicon.png" type="image/png">
    <link rel="apple-touch-icon" href="public/assets/avatar-3d.jpg">
    <link rel="stylesheet" href="public/css/style.css?v=<?php echo filemtime(__DIR__ . '/public/css/style.css'); ?>">
</head>
<body>

    <?php include 'partials/_navigation.php'; ?>

    <main>
        <section id="blog-page" class="band" style="padding-top:3.5rem;">
            <div class="wrap wrap-narrow">
                <div style="margin-bottom:2.25rem;">
                    <div class="section-kicker">Writing</div>
                    <h1 class="section-heading">Notes &amp; Articles</h1>
                </div>

                <div class="project-list">
                    <?php foreach ($posts as $id => $post): ?>
                        <a href="post?id=<?php echo $id; ?>" class="project-row" style="grid-template-columns:160px 1fr auto;">
                            <div class="project-num"><?php echo htmlspecialchars($post['date']); ?></div>
                            <div>
                                <h2 class="project-name" style="font-size:1.35rem;"><?php echo htmlspecialchars($post['title']); ?></h2>
                                <p class="project-summary" style="margin-bottom:0;"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                            </div>
                            <span class="project-action">Read &rarr;</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <?php include 'partials/_footer.php'; ?>

    <script src="public/js/app.js?v=<?php echo filemtime(__DIR__ . '/public/js/app.js'); ?>"></script>
</body>
</html>
