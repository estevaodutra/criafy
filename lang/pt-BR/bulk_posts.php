<?php

declare(strict_types=1);

return [
    'title' => 'Posts em massa',
    'more_options' => 'Outras formas de criar posts',
    'channels' => [
        'title' => 'Canais',
        'description' => 'Cada post vai para todos os canais que você escolher.',
        'empty' => 'Conecte um canal para criar posts em massa',
    ],
    'files' => [
        'title' => 'Arquivos',
        'description' => 'Cada arquivo vira um post. Eles saem na ordem em que aparecem aqui.',
        'drop' => 'Solte suas imagens, vídeos ou PDFs aqui',
        'add' => 'Selecionar arquivos',
        'limit' => 'Você pode adicionar até :max arquivos por vez.',
    ],
    'post' => [
        'title' => 'Título',
        'description' => 'Descrição',
        'move_up' => 'Mover para cima',
        'move_down' => 'Mover para baixo',
        'remove' => 'Remover',
        'saved' => 'Salvo',
    ],
    'options' => [
        'title' => 'Opções dos canais',
        'description' => 'Estas opções valem para todos os posts.',
    ],
    'trial_reel' => [
        'description' => 'Cada vídeo sai como reel de teste em todos os canais do Instagram que você escolheu.',
    ],
    'schedule' => [
        'title' => 'Programação',
        'spread' => 'Distribuir pelos dias',
        'spread_hint' => 'Escolha quantos posts saem por dia, e o TryPost espaça os horários por igual.',
        'queue' => 'Usar a fila',
        'queue_hint' => 'Cada post ocupa o próximo horário livre do canal.',
        'queue_unavailable' => 'Para usar a fila, defina horários de postagem em: :channels.',
        'start' => 'Começar em',
        'per_day' => 'Posts por dia',
        'first_time' => 'Primeiro post às',
        'last_time' => 'Último post às',
        'days' => 'Dias',
        'timezone' => 'Horários em :timezone',
        'invalid' => 'Escolha pelo menos um dia e um último horário depois do primeiro.',
    ],
    'blockers' => [
        'channels' => 'Escolha pelo menos um canal.',
        'files' => 'Adicione pelo menos um arquivo.',
        'uploads' => 'Espere os envios terminarem e remova os que falharam.',
        'issues' => 'Alguns arquivos não servem para um canal. Veja os avisos nos posts.',
    ],
    'actions' => [
        'save_drafts' => 'Salvar rascunhos',
        'schedule' => 'Programar (:count)',
        'request_approval' => 'Enviar para aprovação (:count)',
    ],
    'progress' => 'Salvando posts: :saved de :total',
    'result' => [
        'saved' => 'Posts salvos: :count',
        'partial' => 'Posts salvos: :saved de :total. Veja as mensagens nos demais e tente de novo.',
    ],
    'errors' => [
        'save_failed' => 'Não foi possível salvar este post. Verifique sua conexão e tente de novo.',
    ],
    'discard' => [
        'title' => 'Sair sem salvar?',
        'description' => 'Os posts que você ainda não salvou serão perdidos.',
        'action' => 'Sair',
    ],
];
