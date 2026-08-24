<?php
include 'includes/header.php';
?>

<main class="main-content">

    <section class="compatibilidade">

        <h1>Medidor de Compatibilidade</h1>

        <form action="processa.php" method="POST">

            <div class="campo">

                <label for="nome1">
                    PRIMEIRO NOME
                </label>

                <input
                    type="text"
                    id="nome1"
                    name="nome1"
                    required
                >

            </div>


            <div class="campo">

                <label for="nome2">
                    SEGUNDO NOME
                </label>

                <input
                    type="text"
                    id="nome2"
                    name="nome2"
                    required
                >

            </div>


            <div class="campo resultado-campo">

                <span class="resultado-label">
                    COMPATIBILIDADE
                </span>

                <div class="resultado-preview">
                    —
                </div>

            </div>


            <button type="submit">
                CALCULAR COMPATIBILIDADE
            </button>

        </form>

    </section>

</main>

<?php
include 'includes/footer.php';
?>