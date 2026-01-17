<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "connect.php";?>
    <title>Welcome</title>
</head>
<body>
    <navbar></navbar>
    <main>
        <?php
    $result = mysqli_query($mysqli, "SELECT name FROM FoodFirms");
        // $row = mysqli_fetch_assoc($result);
        echo $mysqli->affected_rows;
        ?>
    </main>
    <footer></footer>
</body>
</html>