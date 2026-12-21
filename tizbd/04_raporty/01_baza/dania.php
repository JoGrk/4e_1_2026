<?php
$link = new mysqli('localhost', 'root', '', '4e_1_dania');
$sql = "
        SELECT nazwa
        FROM dania
      ";
$result = $link->query($sql);
$dishes = $result->fetch_all(1);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <ul>
        <!-- <li> {nazwa} </li> -->
            <?php

    echo "<h1> raport dania </h1>";
        foreach($dishes as $dish){
            echo " <li> {$dish['nazwa']} </li>";
        }
    ?>
    </ul>

</body>
</html>

<?php
$link->close();
?>