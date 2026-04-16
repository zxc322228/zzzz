<?php
$conn = new mysqli("localhost", "root", "12345678", "smartphone_db");
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Телефоны</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="row">

        <?php while($row = $result->fetch_assoc()): ?>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title"><?= $row['name'] ?></h5>
                    <p class="card-text">
                        Процессор: <?= $row['processor'] ?><br>
                        Оперативная память: <?= $row['ram'] ?> ГБ ОЗУ<br>
                        Встроенная память: <?= $row['storage'] ?> ГБ<br>
                        Камера: <?= $row['camera'] ?> мегапикселей<br>
                    </p>
                    <h4 class="text-primary"><?= $row['price'] ?> ₽</h4>
                </div>
            </div>
        </div>

        <?php endwhile; ?>

    </div>
</div>  

</body>
</html>
