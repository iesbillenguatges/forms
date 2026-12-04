?php
// Recoger los datos enviados mediante GET o POST
$datos = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? $_POST
    : $_GET;

// Obtener los valores
$firstname = htmlspecialchars($datos['fname'] ?? '');
$lastname  = htmlspecialchars($datos['lname'] ?? '');
?>

<!DOCTYPE html>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Submitted Form Data</title>
</head>
<body>

<h1>Submitted Form Data</h1>

<p>Your input was received as:</p>

<p>First name: <?php echo $firstname; ?></p>
<p>Last name: <?php echo $lastname; ?></p>

</body>
</html>
