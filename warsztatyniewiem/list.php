<?php
$db = new mysqli("localhost", "root", "", "warsztaty");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $q = "SELECT * FROM users";
    $results = $db->query($q);
    echo "<table border='1'>";

    while($row = $results->fetch_assoc()) {
        echo "<tr>";
        $id = $row['id'];
        $name = $row['name'];
        $surname = $row['surname'];
        
        echo "<td> $id </td>";
        echo "<td> $name </td>";
        echo "<td> $surname </td>";

        echo "</tr>";
    }
    echo "</table>";

    ?>

    <?php
    $results = $db->query($q);
    echo '<form action="user.php" method="post">';
    echo '<SELECT name="userID">';

        while($row = $results->fetch_assoc()) {
        echo "<tr>";
        $id = $row['id'];
        $name = $row['name'];
        $surname = $row['surname'];

        echo "<option value='$id'>$name $surname</option>";
    }

    echo '</select><br>';
    echo '<input type="submit" value="Wybierz uzytkownika">';
    echo '</form>';
    ?>
</body>
</html>

<?php
$db->close();
?>