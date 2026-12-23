<?php

declare(strict_types=1);

return [
    'title' => 'Posts en lote',
    'more_options' => 'Otras formas de crear posts',
    'channels' => [
        'title' => 'Canales',
        'description' => 'Cada post va a todos los canales que elijas.',
        'empty' => 'Conecta un canal para crear posts en lote',
    ],
    'files' => [
        'title' => 'Archivos',
        'description' => 'Cada archivo se convierte en un post. Salen en el orden que ves aquí.',
        'drop' => 'Suelta aquí tus imágenes, videos o PDF',
        'add' => 'Seleccionar archivos',
        'limit' => 'Puedes añadir hasta :max archivos a la vez.',
    ],
    'post' => [
        'title' => 'Título',
        'description' => 'Descripción',
        'move_up' => 'Subir',
        'move_down' => 'Bajar',
        'remove' => 'Quitar',
        'saved' => 'Guardado',
    ],
    'options' => [
        'title' => 'Opciones de los canales',
        'description' => 'Estas opciones se aplican a todos los posts.',
    ],
    'trial_reel' => [
        'description' => 'Cada video sale como reel de prueba en todos los canales de Instagram que elegiste.',
    ],
    'schedule' => [
        'title' => 'Programación',
        'spread' => 'Repartir por días',
        'spread_hint' => 'Elige cuántos posts salen al día y TryPost los espacia por igual.',
        'queue' => 'Usar la cola',
        'queue_hint' => 'Cada post ocupa el próximo horario libre del canal.',
        'queue_unavailable' => 'Para usar la cola, define horarios de publicación en: :channels.',
        'start' => 'Empezar el',
        'per_day' => 'Posts por día',
        'first_time' => 'Primer post a las',
        'last_time' => 'Último post a las',
        'days' => 'Días',
        'timezone' => 'Horarios en :timezone',
        'invalid' => 'Elige al menos un día y una última hora posterior a la primera.',
    ],
    'blockers' => [
        'channels' => 'Elige al menos un canal.',
        'files' => 'Añade al menos un archivo.',
        'uploads' => 'Espera a que terminen las subidas y quita las que fallaron.',
        'issues' => 'Algunos archivos no sirven para un canal. Revisa los avisos en los posts.',
    ],
    'actions' => [
        'save_drafts' => 'Guardar borradores',
        'schedule' => 'Programar (:count)',
        'request_approval' => 'Enviar a aprobación (:count)',
    ],
    'progress' => 'Guardando posts: :saved de :total',
    'result' => [
        'saved' => 'Posts guardados: :count',
        'partial' => 'Posts guardados: :saved de :total. Revisa los mensajes en los demás e inténtalo de nuevo.',
    ],
    'errors' => [
        'save_failed' => 'No se pudo guardar este post. Revisa tu conexión e inténtalo de nuevo.',
    ],
    'discard' => [
        'title' => '¿Salir sin guardar?',
        'description' => 'Se perderán los posts que aún no has guardado.',
        'action' => 'Salir',
    ],
];
