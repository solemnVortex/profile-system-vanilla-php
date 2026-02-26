<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error</title>
    <link rel="stylesheet" href="<?= __PUBLIC__ . "styles/main.css" ?>">
    <link rel="stylesheet" href="<?= __PUBLIC__ . "styles/error.css" ?>">
</head>

<body>
    <div>
        <h1>ERROR <?= $status ?></h1>
        <p><?= $type ?></p>
        <a href="/profilesystemocd">&larr; Back to Home</a>
    </div>
</body>

</html>