<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital-Paciente</title>
    <link rel="stylesheet" href="hospital.css">
</head>

<body>

    <fieldset class="fieldset-inicio">
        <div class="inicio">
            <a href="inicioHospital.html">Inicio</a><img class="icon" src="iconH.png">
        </div>
    </fieldset>

    
    <form method="post" class="hospital-P">
        <fieldset class="fieldset-paciente">
            <label>Nome:</label>
            <input type="text" name="nomeP" id="nomeP" placeholder="Digite o nome completo">
            <br><br>

            <label>CPF:</label>
            <input type="text" name="cpf" id="cpf" placeholder="Digite o CPF">
            <br><br>

            <label>Nome da Mãe:</label>
            <input type="text" name="nomeM" id="nomeM" placeholder="Digite o nome da mãe">
            <br><br>

            <label>Data de Nascimento:</label>
            <input type="text" name="dataNasci" id="dataNasci" placeholder="Nascimento">

            <input type="submit" value="Enviar">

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
        $nomeP = $_POST["nomeP"];
        $cpf = $_POST["cpf"];
        $nomeM = $_POST["nomeM"];
        $dataNasci = $_POST["dataNasci"];

        $sql = "insert into paciente (
  	            nomeP,
  	            cpf,
                nomeM,
                dataNasci
                ) values (
                '$nomeP',
                '$cpf',
                '$nomeM',    
                '$dataNasci'     	                    
                 ); ";

        if (mysqli_query($conn, $sql)) {
            echo "<p>Comando executado com sucesso</p>";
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