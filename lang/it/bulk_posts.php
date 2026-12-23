<?php

declare(strict_types=1);

return [
    'title' => 'Post in blocco',
    'more_options' => 'Altri modi per creare post',
    'channels' => [
        'title' => 'Canali',
        'description' => 'Ogni post va su tutti i canali che scegli.',
        'empty' => 'Collega un canale per creare post in blocco',
    ],
    'files' => [
        'title' => 'File',
        'description' => 'Ogni file diventa un post. Escono nell\'ordine che vedi qui.',
        'drop' => 'Trascina qui immagini, video o PDF',
        'add' => 'Seleziona file',
        'limit' => 'Puoi aggiungere fino a :max file alla volta.',
    ],
    'post' => [
        'title' => 'Titolo',
        'description' => 'Descrizione',
        'move_up' => 'Sposta su',
        'move_down' => 'Sposta giù',
        'remove' => 'Rimuovi',
        'saved' => 'Salvato',
    ],
    'options' => [
        'title' => 'Opzioni dei canali',
        'description' => 'Queste opzioni valgono per tutti i post.',
    ],
    'trial_reel' => [
        'description' => 'Ogni video esce come reel di prova su tutti i canali Instagram scelti.',
    ],
    'schedule' => [
        'title' => 'Programmazione',
        'spread' => 'Distribuisci sui giorni',
        'spread_hint' => 'Scegli quanti post escono al giorno e TryPost li distanzia in modo uniforme.',
        'queue' => 'Usa la coda',
        'queue_hint' => 'Ogni post prende il prossimo orario libero del canale.',
        'queue_unavailable' => 'Per usare la coda, imposta gli orari di pubblicazione per: :channels.',
        'start' => 'Inizia il',
        'per_day' => 'Post al giorno',
        'first_time' => 'Primo post alle',
        'last_time' => 'Ultimo post alle',
        'days' => 'Giorni',
        'timezone' => 'Orari in :timezone',
        'invalid' => 'Scegli almeno un giorno e un ultimo orario dopo il primo.',
    ],
    'blockers' => [
        'channels' => 'Scegli almeno un canale.',
        'files' => 'Aggiungi almeno un file.',
        'uploads' => 'Attendi la fine dei caricamenti e rimuovi quelli non riusciti.',
        'issues' => 'Alcuni file non vanno bene per un canale. Controlla gli avvisi sui post.',
    ],
    'actions' => [
        'save_drafts' => 'Salva come bozze',
        'schedule' => 'Programma (:count)',
        'request_approval' => 'Invia per approvazione (:count)',
    ],
    'progress' => 'Salvataggio dei post: :saved di :total',
    'result' => [
        'saved' => 'Post salvati: :count',
        'partial' => 'Post salvati: :saved di :total. Controlla i messaggi sugli altri e riprova.',
    ],
    'errors' => [
        'save_failed' => 'Impossibile salvare questo post. Controlla la connessione e riprova.',
    ],
    'discard' => [
        'title' => 'Uscire senza salvare?',
        'description' => 'I post non ancora salvati andranno persi.',
        'action' => 'Esci',
    ],
];
