<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/css/main.css">
  <title>{block name="title"}Блог{/block}</title>
</head>
<body>
<header>
  <nav>
    <ul class="nav">
      <li><a href="/">Домой</a></li>
    </ul>
  </nav>
</header>

<main>
    {block name="content"}{/block}
</main>

<footer>
  &copy; Evgenii Salnikov, 2026
</footer>
</body>
</html>
