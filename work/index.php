<?php
session_start(); 

if (!isset($_SESSION['username'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
}
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['username']);
    header("location: login.php");
}

// Підключення до бази рецептів
$db = mysqli_connect('127.0.0.1', 'root', '', 'recipes');
if (!$db) {
    die("Помилка підключення: " . mysqli_connect_error());
}

$username = $_SESSION['username'];

// Отримуємо рецепти конкретного користувача
$query = "SELECT * FROM recipes WHERE usename='$username' ORDER BY name ASC";
$result = mysqli_query($db, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="header">
    <h2>Home Page</h2>
</div>
<div class="content">
    <?php if (isset($_SESSION['success'])) : ?>
      <div class="error success" >
        <h3>
          <?php 
            echo $_SESSION['success']; 
            unset($_SESSION['success']);
          ?>
        </h3>
      </div>
    <?php endif ?>

    <?php if (isset($_SESSION['username'])) : ?>
        <p>Welcome <strong><?php echo $_SESSION['username']; ?></strong></p>
        <p> <a href="index.php?logout='1'" style="color: red;">logout</a> </p>
        
        <div class="add-container">
            <h2>Add Recipe</h2>
            <button class="add-btn" onclick="window.location.href='add.php'">Add</button>
        </div>
        
        <div class="table-container">
            <h2>Список рецептів</h2>
            <table>
                <thead>
                    <tr>
                        <th>Назва</th>
                        <th>Інгредієнти</th>
                        <th>Приготування</th>
                        <th>Смак</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['ingredients']); ?></td>
                                <td><?php echo htmlspecialchars($row['instructions']); ?></td>
                                <td><?php echo htmlspecialchars($row['taste']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Рецептів ще немає</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>

</body>
</html>