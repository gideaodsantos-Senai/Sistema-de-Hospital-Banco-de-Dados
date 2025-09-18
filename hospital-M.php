<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital-Médico</title>
    <link rel="stylesheet" href="hospital.css">
</head>

<body>
    <fieldset class="fieldset-inicio">
        <div class="inicio">
            <a href="inicioHospital.html">Inicio</a><img class="icon" src="iconH.png">
        </div>
    </fieldset>
    <form method="post" class="hospital-M">
        <fieldset class="fieldset-medico">
            <label>Nome:</label>
            <input type="text" name="nomeM" id="nomeM" placeholder="Digite o nome do Médico">
            <br><br>

            <label>Especialidade</label>
            <input type="text" name="especialidade" id="especialidade" placeholder="Digite a Especialidade">
            <br><br>

            <label>Número CRM</label>
            <input type="text" name="numeroCRM" id="numero CRM" placeholder="Digite o número CRM">

            <input type="submit" value="Enviar">

            <a href="inicioCadastro">Inicio</a>
        </fieldset>

    </form>

    <?php
    $servername = "localhost";
    $database = "bancohospital";
    $username = "root";
    $password = "";

    $conn = mysqli_connect(
        $servername,
        $username,
        $password,
        $database
    );
    if (!$conn) {
        die("Falha na conexão: " . mysqli_connect_error());
    }
    echo "<p class='text'>Conectado com Sucesso</p>";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nomeM = $_POST["nomeM"];
        $especialidade = $_POST["especialidade"];
        $numeroCRM = $_POST["numeroCRM"];

        $sql = "insert into medico (
  	            nomeM,
                especialidade,
                numeroCRM
                ) values (
                '$nomeM',
                '$especialidade',    
                '$numeroCRM' 	                    
                 ); ";

        if (mysqli_query($conn, $sql)) {
            echo "<p class='text'>Comando executado com sucesso</p>";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
        mysqli_close($conn);
    }
    ;
    ;

    ?>
</body>

</html>