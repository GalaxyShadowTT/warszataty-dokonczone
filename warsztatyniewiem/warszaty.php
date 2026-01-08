witam na php stream_resolve_include_path
<pre>
<?php
var_dump($_POST);

$name = $_POST['name'];

$surname = $_POST['surname'];

// echo "siema, $name $surname!";

$db = new mysqli("localhost", "root", "", "warsztaty");

$q = "INSERT INTO users (name, surname) VALUES('$name', '$surname')";

$db->query($q);

$db->close();
?>