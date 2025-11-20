<?php include('server.php') ?>
<!DOCTYPE html>
<html>
<head>
  <title>Registration system PHP and MySQL</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	
    <div class="header">
    <h2>Add Recipe</h2>
  </div>

  <form action="recipes.php" method="post">

      <div class="input-group">
  	  <label>Username</label>
  	  <input type="text" name="username" value="<?php echo $username; ?>">
  	</div>
	
	<div class="input-group">
      <label>Назва страви</label>
      <input type="text" name="name" placeholder="Введіть назву страви" value="<?php echo $name; ?>" required>
    </div>

    <div class="input-group">
      <label>Інгредієнти</label>
      <textarea name="ingredients" rows="3" placeholder="Перерахуйте інгредієнти" required><?php echo $ingr; ?></textarea>
    </div>

    <div class="input-group">
      <label>Приготування</label>
      <textarea name="instructions" rows="4" placeholder="Опишіть процес приготування" required><?php echo $recip; ?></textarea>
    </div>

    <div class="input-group">
      <label>Смак</label>
      <input type="text" name="taste" placeholder="Від 1 до 10" value="<?php echo $tasty; ?>" required>
    </div>

    <div class="input-group">
      <button type="submit" class="btn">Додати рецепт</button>
    </div>
  </form>

  <p class="back-link">Повернутись до <a href="index.php">списку рецептів</a></p>
  
</body>
</html>