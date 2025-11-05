<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $data_nascimento = $_POST['data_nascimento'];
    $idade = $_POST['idade'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $endereco = $_POST['endereco'];
    $empresas = $_POST['empresa'] ?? [];
    $cargos = $_POST['cargo'] ?? [];
    $descricoes = $_POST['descricao'] ?? [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Currículo - <?= htmlspecialchars($nome) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-green-50">
  <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl mt-10 p-8 border-t-8 border-green-600">
    <div class="text-center mb-6">
      <h1 class="text-3xl font-bold text-green-700"><?= htmlspecialchars($nome) ?></h1>
      <p class="text-gray-700"><?= htmlspecialchars($email) ?> | <?= htmlspecialchars($telefone) ?></p>
      <p class="text-gray-600"><?= htmlspecialchars($endereco) ?></p>
      <p class="text-gray-500 text-sm">Idade: <?= htmlspecialchars($idade) ?> anos | Nasc.: <?= htmlspecialchars($data_nascimento) ?></p>
    </div>

    <h2 class="text-2xl font-semibold text-green-700 border-b-2 border-green-300 mb-4">Experiências Profissionais</h2>
    <?php foreach ($empresas as $i => $empresa): ?>
      <div class="mb-4">
        <h3 class="text-lg font-bold text-green-600"><?= htmlspecialchars($empresa) ?></h3>
        <p class="text-gray-700 font-semibold"><?= htmlspecialchars($cargos[$i]) ?></p>
        <p class="text-gray-600"><?= htmlspecialchars($descricoes[$i]) ?></p>
      </div>
    <?php endforeach; ?>

    <div class="text-center mt-8">
      <button onclick="window.print();" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 shadow-lg">
        Imprimir / Baixar Currículo
      </button>
    </div>
  </div>
</body>
</html>
