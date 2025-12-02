<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title?></title>
    <link rel="stylesheet" href="../questions.css">
</head>
<body>
    <header id="admin">
        <h1>Internet Questions Database Admin Area<br />
        Manage questions, cateogories and authors</h1>
    </header>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <!-- <li><a href="index.php">Public Site</a></li> -->
            <li><a href="../admin/question.php">Questions List</a></li>
            <li><a href="../user_manager/index.php">Users Manager</a></li>
            <li><a href="addquestion.php">Add a new Question</a></li>
            <li><a href="modules.php">Modules</a></li>
            <li><a href="login/Logout.php">Public Site/Logout</a></li>
            <li>
                <a href="email.php">Email
                    <?php if (isset($unreadCount) && $unreadCount > 0): ?>
                        <span style="background-color: red; color: white; padding: 2px 6px; border-radius: 50%; font-size: 0.8em; margin-left: 5px;"><?= $unreadCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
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