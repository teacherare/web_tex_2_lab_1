<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forma</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container-fluid">
    <h2 class="text-center">Ro'yxatdan o'tish oynasi</h2>
    <form action="check.php" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-12 col-sm-6 col-md-4">
                <label for="a" class="form-label">Familiyasi:</label>
                <input type="text" name="a" id="a" class="form-control" value="<?php if(!empty($_POST['a'])) echo htmlspecialchars($_POST['a'], ENT_QUOTES); ?>">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="b" class="form-label">Ismi:</label>
                <input type="text" name="b" id="b" class="form-control" value="<?php if(!empty($_POST['b'])) echo htmlspecialchars($_POST['b'], ENT_QUOTES); ?>">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="c" class="form-label">Jinsi:</label>
                <select name="c" id="c" class="form-select">
                    <option value="erkak" <?php if(!empty($_POST['c']) && $_POST['c']=='erkak') echo "selected"; ?>>Erkak</option>
                    <option value="ayol" <?php if(!empty($_POST['c']) && $_POST['c']=='ayol') echo "selected"; ?>>Ayol</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="d" class="form-label">Tug'ilgan sanasi:</label>
                <input type="date" name="d" id="d" class="form-control" value="<?php if(!empty($_POST['d'])) echo htmlspecialchars($_POST['d'], ENT_QUOTES); ?>">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="e" class="form-label">Email:</label>
                <input type="data" name="e" id="e" class="form-control" value="<?php if(!empty($_POST['e'])) echo htmlspecialchars($_POST['e'], ENT_QUOTES); ?>">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="f" class="form-label">Shaxsiy web sahifasi:</label>
                <input type="url" name="f" id="f" class="form-control" value="<?php if(!empty($_POST['f'])) echo htmlspecialchars($_POST['f'], ENT_QUOTES); ?>">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="g" class="form-label">Telefon raqami:</label>
                <input type="text" name="g" id="g" class="form-control" value="<?php if(!empty($_POST['g'])) echo htmlspecialchars($_POST['g'], ENT_QUOTES); ?>">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label for="h" class="form-label">Rasmi:</label>
                <input type="file" name="h" id="h" class="form-control" accept = "image/*" ">
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <button type="submit" class="btn btn-primary ps-20 mt-4">Bazaga qo'shish</button>
            </div>
        </div>
    </form>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>

