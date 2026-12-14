<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'My Website') ?></title>

    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <script src="https://cdn.jsdelivr.net/npm/htmx.org@2.0.11/dist/htmx.min.js" integrity="sha384-2OatzQy1H+Zd/IIrjr1TcuDGqLXeHhbooAyJY1KdQMKnr4LZ22k31GBLdYKHmVjg" crossorigin="anonymous"></script>

</head>
<body>

    <!-- Header -->
    <header>
        <h1>Venture Theme Layout</h1>
        <?php echo asset('css/style.css'); ?>
        <nav>
            <a href="/hello">Hello</a>
            <a href="/test">Test</a>
            <a href="/subpage">subpage</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        <?php echo $content; ?>
    </main>

    <!-- Footer -->
    <footer>
        Copyright &copy; <?= date('Y') ?> theme Website
    </footer>

</body>
</html>