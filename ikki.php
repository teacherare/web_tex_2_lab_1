<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foydalanuvchi haqida ma'lumotlar</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container">
    <p> Hurmatli <?php echo $_SESSION['fam']." ".$_SESSION['ism']."!"; ?> 
        Siz ro'yxatdan muvaffaqiyatli o'tdingiz! 
        Iltimos yuklagan rasmingiz, emailingiz va tug'ilgan sanangiz to'g'riligiga 
        e'tibor bering!     </p>
    <p> Tug'ilgan sanangiz: <?php echo $_SESSION['tsana']; ?> </p>
    <p> Emailingiz: <?php echo $_COOKIE['email']; ?> </p>
    <img src="<?php echo $_SESSION['fayl']; ?>" class='rounded-circle' width=200>
</body>
</html>

