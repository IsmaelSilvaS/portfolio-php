<?php

$itens = [
    ["href" => "#projetos", "texto" => "Projetos"],
    ["href" => "#", "texto" => "GitHub"],
    ["href" => "#", "texto" => "LinkedIn"],
    ["href" => "#", "texto" => "Instagram"]
]

?>

<header class="mx-auto max-w-screen-lg px-3 py-6 flex items-center justify-between">
    <div class="font-bold text-xl text-cyan-600 font-mono">
        Meu Portfolio
    </div>
    <div>
        <ul class="flex gap-x-3 font-medium text-gray-200">

            <?php foreach($itens as $item): ?>
                
                <li class="hover:underline"><a href="<?= $item['href'] ?>"><?= $item['texto'] ?></a></li>

            <?php endforeach; ?>
            
        </ul>
    </div>
</header>