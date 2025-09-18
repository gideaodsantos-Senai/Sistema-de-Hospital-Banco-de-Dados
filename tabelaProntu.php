<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela Prontuário</title>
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
    $sql = "select * from prontuario";
    $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");

    // Loop para ler todos os regristos
    
    echo "<fieldset>";
    echo "<legend>Tabela de Prontuário</legend>";
    echo "<table>";

    echo "<th>";
    echo "ID";
    echo "</th>";

    echo "<th>";
    echo "ID do Paciente";
    echo "</th>";

    echo "<th>";
    echo "ID do Médico";
    echo "</th>";

    echo "<th>";
    echo "Data da Consulta";
    echo "</th>";

    echo "<th>";
    echo "Data do Registro";
    echo "</th>";

    echo "<th>";
    echo "Descrição de Sintomas";
    echo "</th>";

    echo "<th>";
    echo "Descrição do Médico";
    echo "</th>";

    echo "<th>";
    echo "Prescrição";
    echo "</th>";
    

    while ($linha = mysqli_fetch_assoc($resultado)) {

        echo "<tr>";

        echo "<td>";
        echo $linha['id'];
        echo "</td>";


        echo "<td>";
        echo $linha['idP'];
        echo '</td>';


        echo '<td>';
        echo $linha['idM'];
        echo '</td>';

        echo '<td>';
        echo $linha['dataConsul'];
        echo '</td>';

        echo '<td>';
        echo $linha['dataRegis'];
        echo '</td>';

        echo '<td>';
        echo $linha['descriSinto'];
        echo '</td>';

        echo '<td>';
        echo $linha['descriM'];
        echo '</td>';

        echo '<td>';
        echo $linha['prescri'];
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