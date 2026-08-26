<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/css/main.css">
    <title>{block name="title"}Blog{/block}</title>
</head>
<body>
<header>
    <ul class="header-nav">
        <li><a href="/">Home page</a></li>
    </ul>
</header>

<main>
    {block name="content"}{/block}
</main>

<footer>
    @ Evgenii Salnikov, 2026
</footer>
</body>
</html>
