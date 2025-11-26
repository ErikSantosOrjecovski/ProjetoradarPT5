<?php
$localhost = "paparella.com.br";
$username = "paparell_multas";
$password = "@Senai2025";
$database = "paparell_multas";

$conn = new mysqli($localhost, $username, $password, $database);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// 🔍 Pegando termo da busca (se existir)
$buscar = isset($_GET['buscar']) ? $_GET['buscar'] : "";

// 🔍 Se não digitou nada → mostra tudo
if ($buscar === "") {
    $sql = "SELECT id_multa, veiculo, hora, nivel, valor, status 
            FROM multas 
            ORDER BY id_multa DESC";
} else {
    // 🔍 Se digitou → filtra por ID ou nome do veículo
    $sql = "SELECT id_multa, veiculo, hora, nivel, valor, status 
            FROM multas
            WHERE id_multa LIKE '%$buscar%'
               OR veiculo LIKE '%$buscar%'
            ORDER BY id_multa DESC";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Multas - Sistema IoT</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>

<body>

<header>
    <h1>Radar de Multas</h1>
    <nav>
        <ul>
            <li><a href="index.php">Início</a></li>
            <li><a class="ativo" href="multas.php">Multas</a></li>
            <li><a href="sobre.php">Sobre</a></li>
        </ul>
    </nav>
</header>

<div class="container">

    <!-- 🔵 BLOCO DE BUSCA (IGUAL AO SEU ORIGINAL) -->
    <div class="card">

        <h2 class="center">Buscar Veículo</h2>
        <p class="center">Digite a placa para consultar informações 🔍</p>

        <p class="center aviso-preencher" id="avisoPreencher">
            ⚠️ Preencha a placa para realizar a busca.
        </p>

        <form method="GET" action="multas.php">
            <div class="busca-row center">
                <input 
                    id="placaInput"
                    name="buscar"
                    placeholder="Ex: ABC-1234"
                    value="<?php echo $buscar; ?>"
                >
                <button class="btn" id="btnBuscar" type="submit">Buscar</button>
                <a href="multas.php" class="btn secondary" id="btnLimpar">Limpar</a>
            </div>
        </form>

        <!-- 🔵 LOADING -->
        <div id="loading" class="loading hidden">
            <div class="spinner"></div>
            <p>Buscando dados do sistema...</p>
        </div>

        <!-- 🔵 MENSAGEM DE ERRO -->
        <p id="erroMsg" class="erro-msg hidden">❌ Nenhum dado encontrado.</p>

        <h3 class="center" style="color:var(--blue); margin-top: 25px;">
            EXEMPLO: Visualização de dados do sistema.
        </h3>

        <table class="tabela-linhas">
            <tr>
                <th>Placa</th>
                <th>Cor</th>
                <th>Valor da Multa</th>
                <th>Hora</th>
                <th>Status</th>
            </tr>

            <tr>
                <td>ABC-1234</td>
                <td>Preto</td>
                <td>R$ 150,00</td>
                <td id="horaAtualExample">--:--:--</td>
                <td style="color:red; font-weight:bold;">Pendente</td>
            </tr>
        </table>
    </div>

    <!-- 🔵 TÍTULO -->
    <h2 class="table-title center">Multas Registradas</h2>

    <!-- 🔵 TABELA REAL (COM BUSCA APLICADA) -->
    <div class="card">
        <table class="tabela-linhas">
            <tr>
                <th>ID da Multa</th>
                <th>Veículo</th>
                <th>Data</th>
                <th>Nível</th>
                <th>Valor</th>
                <th>Status</th>
            </tr>

            <?php
            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

                    $nivelColor = "";
                    if ($row["nivel"] === "Grave") $nivelColor = "style='color:red;font-weight:bold;'";
                    if ($row["nivel"] === "Gravíssima") $nivelColor = "style='color:#b30000;font-weight:bold;'";

                    $statusColor = ($row["status"] === "Pendente")
                                    ? "style='color:red;font-weight:bold;'"
                                    : "";

                    echo "<tr>";
                    echo "<td>{$row['id_multa']}</td>";
                    echo "<td>{$row['veiculo']}</td>";
                    echo "<td>{$row['hora']}</td>";
                    echo "<td $nivelColor>{$row['nivel']}</td>";
                    echo "<td>R$ {$row['valor']}</td>";
                    echo "<td $statusColor>{$row['status']}</td>";
                    echo "</tr>";
                }

            } else {
                echo "<tr><td colspan='6' style='text-align:center;color:red;font-weight:bold;'>Nenhum resultado encontrado</td></tr>";
            }

            $conn->close();
            ?>
        </table>
    </div>

</div>

</body>
</html>