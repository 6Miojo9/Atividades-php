<?php
// Array com aulas e arquivos
$aulas = [
    "aula02" => ["index.php"],
    "aula03" => ["aritmeticos.php","aspas.php","atribuicao.php","comentarios.php","concatenar.php","constante.php","get.php?a=10&b=20","logica.php","relacionais.php","tipo.php","variaveis.php"],
    "aula04" => ["form1.html","form2.html"],
    "aula05" => ["if_else.html","media.html"],
    "aula06" => ["calculadora.html","switch.html"],
    "aula07" => ["contador.php","while_dinamico.php","while.php"],
    "aula08" => ["dowhile.php","tabuada.php"],
    "aula09" => ["for.php","primo.html"],
    "aula10" => ["funcao_com_par.php","funcao_com_retorno.php","funcao_mostra.php","funcao_multiplos.php","funcao_ref.php","funcao_sem_par.php","funcao_sem_retorno.php","funcao_valor.php","funcoes_mostrar.php"],
    "aula11" => ["exe01.php","exe02.php","vetor1.php","vetor2.php","vetor3.php","vetor4.php","vetor5.php","vetor6.php"],
    "aula13" => ["index.php"]
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Atividade 7</title>
  <link rel="stylesheet" href="style.css">
  <style>
    button{
      margin: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h3>Atividade 7</h3>
    <?php 
    $i = 0;
    while ($i < count($aulas)) {
        $aulaNome = array_keys($aulas)[$i];
        echo "<button onclick=\"abrirModal('$aulaNome')\">$aulaNome</button>";
        $i++;
    }
    ?>
  </div>

  <!-- Modais dinâmicos -->
  <?php foreach ($aulas as $aula => $arquivos): ?>
    <div id="modal-<?php echo $aula; ?>" class="modal">
      <div class="modal-content">
        <button class="close" onclick="fecharModal('<?php echo $aula; ?>')">Fechar</button>
        <h3><?php echo ucfirst($aula); ?></h3>
        <div class="exercicios">
          <?php foreach ($arquivos as $arq): ?>
            <button onclick="window.location.href='<?php echo $aula.'/'.$arq; ?>'">
              <?php echo $arq; ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <script>
    function abrirModal(aula) {
      document.getElementById("modal-" + aula).style.display = "flex";
    }
    function fecharModal(aula) {
      document.getElementById("modal-" + aula).style.display = "none";
    }
  </script>
</body>
</html>
