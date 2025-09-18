<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=x, initial-scale=1.0">
    <title>Inicio</title>

    <style>
        body {
            
            background-color: rgb(189, 188, 188);
        }

        .navegacao {
            display: flex;
            justify-self: center;
            align-items: center;
            justify-content: center;
            padding: 19px;
            background-color: #303030;
        }

        .menu ul {
            text-align: center;
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 50px;
        }

        .menu a {
            text-decoration: none;
            color: rgb(189, 188, 188);
            font-size: 27px;
        }

        .menu a:hover {
            color: white;
        }
    </style>
</head>

<body>

    <div class="navegacao">
        <div class="menu">
            <ul>
                <li><a href="cadastrarCliente.php">Cadastrar Cliente</a></li>
                <li><a href="cadastrarMovimento.php">Cadastrar Movimento</a></li>
            </ul>
        </div>
    </div>
</body>

</html>