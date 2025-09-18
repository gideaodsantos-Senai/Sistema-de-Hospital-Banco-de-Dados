<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela Paciente</title>
    <link rel="stylesheet" href="tabelaHospital.css">
</head>

<body>

    <fieldset class="fieldset-inicio">
        <div class="inicio">
            <a href="inicioHospital.html">Inicio</a><img class="icon" src="iconH.png">
        </div>
    </fieldset>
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
    echo "<p class='text'>Conectado com sucesso</p>";

    // Mostrar a tabela no site
    $sql = "select * from paciente";
    $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");

    // Loop para ler todos os regristos
    
    echo "<fieldset>";
    echo "<legend>Tabela de Pacientes</legend>";
    echo "<table>";

    echo "<th>";
    echo "ID";
    echo "</th>";

    echo "<th>";
    echo "Nome";
    echo "</th>";

    echo "<th>";
    echo "CPF";
    echo "</th>";

    echo "<th>";
    echo "Nome da Mãe";
    echo "</th>";

    echo "<th>";
    echo "Data de Nascimento";
    echo "</th>";

    while ($linha = mysqli_fetch_assoc($resultado)) {

        echo "<tr>";

        echo "<td>";
        echo $linha['id'];
        echo "</td>";


        echo "<td>";
        echo $linha['nomeP'];
        echo '</td>';


        echo '<td>';
        echo $linha['cpf'];
        echo '</td>';


        echo '<td>';
        echo $linha['nomeM'];
        echo '</td>';


        echo '<td>';
        echo $linha['dataNasci'];
        echo '</td>';

        echo "</tr>";
    }
    echo "</fieldset";
    echo "</table>";

    if (mysqli_query($conn, $sql)) {
        echo "<p class='text'>Comando executado com sucesso</p>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);


    ?>
</body>

</html>