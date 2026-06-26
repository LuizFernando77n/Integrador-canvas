<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Envio de Documentação</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
  <?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $instrutor = $_POST['instrutor'] ?? '';
    $curso = $_POST['curso'];
    $tipo = $_POST['tipo'];

    if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] === 0) {
        $nomeArquivo = $_FILES['arquivo']['name'];
        $caminhoTemp = $_FILES['arquivo']['tmp_name'];
        $destino = 'uploads/' . $nomeArquivo;

        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        move_uploaded_file($caminhoTemp, $destino);
    }

    $dados = [$titulo, $descricao, $instrutor, $curso, $tipo, $nomeArquivo ?? ''];
    $fp = fopen('dados.csv', 'a');
    fputcsv($fp, $dados);
    fclose($fp);

    echo "<p>Dados salvos com sucesso!</p>";
}
?>

<div class="container">
  <h1>Envio de Documentação do Projeto</h1>
  <p>Preencha as informações abaixo e envie os arquivos do projeto.</p>

  <form class="formulario" method="POST" enctype="multipart/form-data">

    <div class="campo">
      <label for="titulo">Título do Projeto</label>
      <input type="text" id="titulo" name="titulo">
    </div>

    <div class="campo">
      <label for="descricao">Descrição do Projeto</label>
      <textarea id="descricao" name="descricao"></textarea>
    </div>

    <div class="campo">
      <label>Nome do Instrutor</label>
      <div class="linha">
        <input type="text" name="instrutor" placeholder="Nome">
      </div>
    </div>

      <div class="campo">

      <div class="campo">
  <label for="curso">Nome do Curso</label>
  <input type="text" id="curso" name="curso" placeholder="Digite o nome do curso">
  </div>

  <label>Tipo de Projeto</label>

  <div class="select-box" onclick="toggleOpcoes()">
    <span id="valorSelecionado">Selecione uma opção</span>
  </div>

  <div class="opcoes-dropdown" id="opcoes">
    <div onclick="selecionarOpcao('Aprendizagem')">Aprendizagem</div>
    <div onclick="selecionarOpcao('Técnico')">Técnico</div>
  </div>

  <!-- valor que vai pro PHP -->
  <input type="hidden" name="tipo" id="tipo">
  
</div>

    <div class="campo">
      <label>Arquivos do Projeto</label>
      <div class="upload">
        <p>⬆ Enviar arquivo</p>
        <span>Arraste ou clique para selecionar</span>
        <input type="file" name="arquivo">
      </div>
    </div>

    <button type="submit" class="btn">Enviar</button>

  </form>
</div>
 
  <script>
    function toggleOpcoes() {
      const opcoes = document.getElementById("opcoes");
      opcoes.style.display = opcoes.style.display === "block" ? "none" : "block";
    }

    function selecionarOpcao(valor) {
      document.getElementById("valorSelecionado").innerText = valor;
      document.getElementById("tipo").value = valor;
      document.getElementById("opcoes").style.display = "none";
    }
  </script>


</body>
</html>