
<?php

$arquivo =  "status.txt";

$status = "Aguardando dados...";

if (file_exists($arquivo)) {

    $statusRecebido = trim(file_get_contents($arquivo));

    if (in_array($statusRecebido, ["LIGADO", "DESLIGADO"])) {
        $status = $statusRecebido;
    }

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="refresh" content="0.1">

    <title>Monitoramento do LED</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            color: #1e293b;
        }

        .status {
            font-size: 28px;
            font-weight: bold;
            margin-top: 20px;
        }

        .ligado {
            color: #16a34a;
        }

        .desligado {
            color: #dc2626;
        }

        .aguardando {
            color: #64748b;
        }

    </style>

</head>

<body>

    <div class="container">

        <h1>Monitoramento do LED</h1>

        <p>Estado atual do pino 10:</p>

        <div class="status
            <?php
                echo $status === "LIGADO"
                    ? "ligado"
                    : ($status === "DESLIGADO"
                        ? "desligado"
                        : "aguardando");
            ?>
        ">

            <?php echo htmlspecialchars($status); ?>

        </div>

        <p>Atualização automática a cada segundo.</p>

    </div>

</body>

</html>
