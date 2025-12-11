<?php

function verificarSeEstaFinalizado($p){
    if($p["finalizado"]){
        return "<span style='color: green'>Finalizado</span>";
    }
    
    return "<span style='color: red'>Não finalizado</span>";
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ismael Santos - Portfolio</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-slate-950 text-white">

    <?php include("./componentes/header.php")?>

    <main class="mx-auto max-w-screen-lg min-h-20 px-3 py-6">
        <!-- hero -->
        <?php include("./componentes/hero.php")?>

        <!-- projetos -->
        <section class="space-y-3 py-6" id="projetos">
            <h2 class="text-2xl font-bold">Meus Projetos</h2>

            <?php include("./componentes/projetos.php")?>

        </section>
    </main>

    <footer class="mx-auto max-w-screen-lg">
        <div class="border-t border-gray-600 pt-6 px-3 text-gray-400 text-sm">

            Copyright <?= date("Y") ?>. Construído por mim mesmo ;)
            
        </div>
        <div></div>
    </footer>
</body>

</html>