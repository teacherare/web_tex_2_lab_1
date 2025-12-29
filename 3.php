<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    salom
    <img src="./upload/1.jpg" width=200>
    <img src="<?php echo $_SESSION['fayl']; ?>" class='rounded-circle' alt='Cinque Terre' width=200>
    <?php
    echo $_SESSION['fayl'];
    ?>
</body>
</html>