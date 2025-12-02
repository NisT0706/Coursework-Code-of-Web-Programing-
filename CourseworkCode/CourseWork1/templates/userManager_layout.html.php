<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title?></title>
    <link rel="stylesheet" href="../questions.css">
</head>
<body>
    <header>
        <h1>User Manager</h1>
    </header>
    <nav>
        <ul>
            <li><a href="../user_manager/editUser.php">Edit User</a></li>
            <li><a href="../user_manager/addUser.php">Add User</a></li>
            <li><a href="../admin/index.php">Back Admin Page</a></li>
        </ul>
    </nav>
    <main>
        <?=$output?>
    </main>
    <footer>
        &copy; IJDB 2023
    </footer>
</body>
</html>