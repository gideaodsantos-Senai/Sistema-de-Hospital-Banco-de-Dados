<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital-Prontuário</title>
    <link rel="stylesheet" href="hospital.css">
</head>

<body>
    <fieldset class="fieldset-inicio">
        <div class="inicio">
            <a href="inicioHospital.html">Inicio</a><img class="icon" src="iconH.png">
        </div>
    </fieldset>
    <form method="post" class="hospital-Prontu">
        <fieldset class="fieldset-prontuario">
            <label>ID do Paciente</label>
            <input type="text" name="idP" id="idP" placeholder="Digite o ID do Paciente">
            <br><br>

            <label>ID do Médico</label>
            <input type="text" name="idM" id="idM" placeholder="Digite o ID do Médico">
            <br><br>

            <label>Data da Consulta</label>
            <input type="text" name="dataConsul" id="dataConsul" placeholder="Digite a data da Consulta">
            <br><br>

            <label>Data do Registro</label>
            <input type="text" name="dataRegis" id="dataRegis" placeholder="Digite a data do Registro">
            <br><br>

            <label>Descrição de Sintomas</label>
            <input type="text" name="descriSinto" id="descriSinto" placeholder="Descreva os Sintomas">
            <br><br>

            <label>Descrição do Médico</label>
            <input type="text" name="descriM" id="descriM" placeholder="Descreva o que o Médico falou">
            <br><br>

            <label>Prescrição</label>
            <input type="text" name="prescri" id="prescri" placeholder="Descreva a Prescrição">
            <br><br>

            <label>Enviar Arquivo</label>
            <input type="file" name="arquivo" id="arquivo">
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
        $idP = $_POST["idP"];
        $idM = $_POST["idM"];
        $dataConsul = $_POST["dataConsul"];
        $dataRegis = $_POST["dataRegis"];
        $descriSinto = $_POST["descriSinto"];
        $descriM = $_POST["descriM"];
        $prescri = $_POST["prescri"];
        $arquivo = $_POST["arquivo"];

        $sql = "insert into prontuario (
  	            idP,
  	            idM,
                dataConsul,
                dataRegis,
                descriSinto,
                descriM,
                prescri,
                arquivo
                ) values (
                '$idP',
                '$idM',
                '$dataConsul',    
                '$dataRegis',
                '$descriSinto',
                '$descriM',
                '$prescri',
                '$arquivo'               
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