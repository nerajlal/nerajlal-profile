<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume - Neraj Lal S</title>
    <link rel="icon" href="public/favicon.png" type="image/png">
    <link rel="apple-touch-icon" href="public/assets/avatar-3d.jpg">
    <link rel="stylesheet" href="public/css/style.css?v=<?php echo filemtime(__DIR__ . '/public/css/style.css'); ?>">
</head>
<body class="bg-background text-foreground">

    <?php include 'partials/_navigation.php'; ?>

    <main>
        <?php include 'partials/_resume.php'; ?>
    </main>

    <?php include 'partials/_footer.php'; ?>

    <script src="public/js/app.js?v=<?php echo filemtime(__DIR__ . '/public/js/app.js'); ?>"></script>
</body>
</html>
