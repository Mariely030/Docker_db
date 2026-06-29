<?php

$host = "db";
$user = "root";
$password = "123456";
$database = "prueba";

$conn = new mysqli($host, $user, $password, $database);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hola Docker</title>
</head>

<body>

<h1>Hola Mundo desde Docker</h1>

<?php

if ($conn->connect_error) {
    echo "<h2>Error conectando a MySQL</h2>";

} else {

    echo "<h2>Conexión exitosa a MySQL</h2>";
}

?>

</body>
</html>