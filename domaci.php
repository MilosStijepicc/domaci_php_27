<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

    <div class="container">
        <form action="Controllers/createNewUserController.php" method="POST">
            <h2>Registracija</h2>

            <input type="text" name="username" placeholder="Unesite username">
            <input type="password" name="password" placeholder="Unesite šifru">

            <button type="submit">Registruj se</button>
        </form>
    </div>

</body>
</html>
