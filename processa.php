<?php
require 'modulos/funcoes.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nome1 = $_POST['nome1'] ?? '';
$nome2 = $_POST['nome2'] ?? '';

$nome1 = trim($nome1);
$nome2 = trim($nome2);

if ($nome1 === '' || $nome2 === '') {
    header('Location: index.php');
    exit;
}

$resultado = calcularCompatibilidade($nome1, $nome2);

include 'includes/header.php';

?>

<main class="main-content">

    <section class="compatibilidade resultado-pagina">

        <h1>Medidor de Compatibilidade</h1>

        <div class="resultado-final">

            <div class="campo">

                <span>PRIMEIRO NOME</span>

                <div class="resultado-input">
                    <?= htmlspecialchars($nome1) ?>
                </div>

            </div>


            <div class="campo">

                <span>SEGUNDO NOME</span>

                <div class="resultado-input">
                    <?= htmlspecialchars($nome2) ?>
                </div>

            </div>


            <div class="campo">

                <span>COMPATIBILIDADE</span>

                <div class="resultado-box">
                    <?= $resultado ?>%
                </div>

            </div>

        </div>

        <a href="index.php" class="voltar">
            NOVO CÁLCULO
        </a>

    </section>

</main>

<?php

include 'includes/footer.php';

?>