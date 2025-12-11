<?php

$techColors = [
    "PHP" => "sky",
    "HTML" => "orange",
    "CSS" => "blue",
    "Tailwind" => "cyan",
    "Javascript" => "yellow",
    "Laravel" => "rose",
    "MySQL" => "teal",
    "JQuery" => "indigo",
    "SQL" => "emerald"
];

$projetos = [
    [
        "titulo" => "Portfolio PHP",
        "finalizado" => false,
        "ano" => 2025,
        "descricao" => "Portfolio criado no módulo de PHP fundamental do curso Formação em PHP da Rocketseat.",
        "stack" => ["PHP", "HTML", "CSS", "Tailwind"],
        "img" => "./img/portfolio.png"
    ],
    [
        "titulo" => "Página de links",
        "finalizado" => false,
        "ano" => 2024,
        "descricao" => "Página de links responsiva para reunir os principais conteúdos em um único lugar, com designer leve e foco na experiência do usuário.",
        "stack" => ["Javascript", "HTML", "CSS"],
        "img" => "./img/pagina-de-links.png"
    ],
    [
        "titulo" => "CRUD - Cursos",
        "finalizado" => true,
        "ano" => 2025,
        "descricao" => "Projeto em laravel de CRUD (Create, Read, Update e Delete) para fins de aprendizado.",
        "stack" => ["Laravel", "PHP", "HTML", "CSS", "MySQL"],
        "img" => "./img/desktop-listar-cursos.png"
    ],
    [
        "titulo" => "To do List",
        "finalizado" => false,
        "ano" => 2025,
        "descricao" => "Este é um projeto de To-Do List desenvolvido para praticar a utilização do PDO.",
        "stack" => ["PHP", "MySQL", "JQuery", "HTML", "CSS", "SQL"],
        "img" => "./img/todo-list.png"
    ],
];

?>
<?php foreach($projetos as $projeto): ?>
<div class="flex items-center bg-slate-800 rounded-lg p-3">
    <div class="w-1/5 flex items-center h-20 overflow-hidden justify-middle">
        <img src="<?= $projeto["img"] ?>" class="w-full h-full object-cover rounded" alt="">
    </div>
    <div class="w-4/5 space-y-3 p-2">
        <div class="flex gap-3 justify-between">
            <h3 class="font-semibold text-xl">
                <?php if($projeto["finalizado"]) :?>✅<?php endif; ?>
                
                <?= $projeto["titulo"] ?>
                
                <?php if($projeto["finalizado"]): ?>

                <span class="text-xs text-gray-400 opacity-50 italic">Finalizado em <?= $projeto["ano"] ?></span>
                
                <?php else: ?>
                    <span class="text-xs text-gray-400 opacity-50 italic">Em desenvolvimento</span>
                <?php endif; ?>

            </h3>

            <div class="space-x-1">
                <?php

                    foreach($projeto["stack"] as $tech): 
                    $color = $techColors[$tech] ?? "slate"; ?>
                    
                        <span class="bg-<?=$color?>-600 text-<?=$color?>-900 rounded-md px-2 py-1 font-semibold text-xs"><?= $tech ?></span>

                <?php endforeach; ?>
            </div>
        </div>
        <p class="leading-6"><?= $projeto["descricao"] ?></p>
    </div>
</div>
<?php endforeach; ?>