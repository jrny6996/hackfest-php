<?php
session_start();
$_SESSION['user'] = rand(0, 9999999);


if (!isset($_SESSION['user'])) {
    header('Location: /login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="js/lib/htmx.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <title>FinTech</title>
</head>

<body class="inter">
    <?php include "db_connect.php" ?>

    <?php include "components/header.php"; ?>
    <main style="margin: 40px">

        <h1>Hdjhf</h1>

        <?php
        $ssn = 'example';
        echo ($ssn);
        ?>

    </main>
    <?php include "components/footer.php"; ?>
    <script type="module" src="js/main.js"></script>

</body>

</html>