<?php
session_start();

// підключення до бази
$db = mysqli_connect('127.0.0.1', 'root', '', 'recipes');
if (!$db) {
    die("Помилка підключення: " . mysqli_connect_error());
}

// оголошуємо змінні
$username = "";
$name = "";
$ingr = "";
$recip = "";
$tasty = "";

// якщо користувач залогінений — підставляємо username
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
}

// якщо форма відправлена — обробляємо
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $ingr = mysqli_real_escape_string($db, $_POST['ingredients']);
    $recip = mysqli_real_escape_string($db, $_POST['instructions']);
    $tasty = mysqli_real_escape_string($db, $_POST['taste']);

    // мінімальна валідація
    $errors = [];
    if (empty($username)) $errors[] = "Введіть username";
    if (empty($name)) $errors[] = "Введіть назву страви";
    if (empty($ingr)) $errors[] = "Введіть інгредієнти";
    if (empty($recip)) $errors[] = "Введіть приготування";

    if (!empty($errors)) {
        echo "<div style='color:red; padding:10px;'>";
        foreach ($errors as $e) echo "<p>$e</p>";
        echo "</div>";
    } else {
        // збереження рецепту без перевірки користувача
        $query = "INSERT INTO recipes (usename, name, ingredients, instructions, taste) 
                  VALUES ('$username', '$name', '$ingr', '$recip', " . ($tasty === "" ? "NULL" : "'$tasty'") . ")";

        if (mysqli_query($db, $query)) {
            header("Location: index.php");
            exit();
        } else {
            echo "Помилка: " . mysqli_error($db);
        }
    }
}
?>
