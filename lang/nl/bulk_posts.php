<?php

declare(strict_types=1);

return [
    'title' => 'Posts in bulk',
    'more_options' => 'Meer manieren om posts te maken',
    'channels' => [
        'title' => 'Kanalen',
        'description' => 'Elke post gaat naar alle kanalen die je kiest.',
        'empty' => 'Koppel een kanaal om posts in bulk te maken',
    ],
    'files' => [
        'title' => 'Bestanden',
        'description' => 'Elk bestand wordt een post. Ze gaan in deze volgorde uit.',
        'drop' => 'Sleep je afbeeldingen, video\'s of pdf\'s hierheen',
        'add' => 'Bestanden kiezen',
        'limit' => 'Je kunt maximaal :max bestanden tegelijk toevoegen.',
    ],
    'post' => [
        'title' => 'Titel',
        'description' => 'Beschrijving',
        'move_up' => 'Omhoog',
        'move_down' => 'Omlaag',
        'remove' => 'Verwijderen',
        'saved' => 'Opgeslagen',
    ],
    'options' => [
        'title' => 'Kanaalopties',
        'description' => 'Deze opties gelden voor alle posts.',
    ],
    'trial_reel' => [
        'description' => 'Elke video gaat als test-reel naar alle gekozen Instagram-kanalen.',
    ],
    'schedule' => [
        'title' => 'Planning',
        'spread' => 'Over dagen verdelen',
        'spread_hint' => 'Kies hoeveel posts er per dag uitgaan, TryPost verdeelt ze gelijkmatig.',
        'queue' => 'De wachtrij gebruiken',
        'queue_hint' => 'Elke post krijgt de volgende vrije tijd van het kanaal.',
        'queue_unavailable' => 'Stel posttijden in om de wachtrij te gebruiken voor: :channels.',
        'start' => 'Beginnen op',
        'per_day' => 'Posts per dag',
        'first_time' => 'Eerste post om',
        'last_time' => 'Laatste post om',
        'days' => 'Dagen',
        'timezone' => 'Tijden in :timezone',
        'invalid' => 'Kies minstens één dag en een laatste tijd na de eerste.',
    ],
    'blockers' => [
        'channels' => 'Kies minstens één kanaal.',
        'files' => 'Voeg minstens één bestand toe.',
        'uploads' => 'Wacht tot de uploads klaar zijn en verwijder de mislukte.',
        'issues' => 'Sommige bestanden passen niet bij een kanaal. Bekijk de waarschuwingen bij de posts.',
    ],
    'actions' => [
        'save_drafts' => 'Opslaan als concept',
        'schedule' => 'Inplannen (:count)',
        'request_approval' => 'Ter goedkeuring sturen (:count)',
    ],
    'progress' => 'Posts opslaan: :saved van :total',
    'result' => [
        'saved' => 'Opgeslagen posts: :count',
        'partial' => 'Opgeslagen posts: :saved van :total. Bekijk de meldingen bij de andere en probeer het opnieuw.',
    ],
    'errors' => [
        'save_failed' => 'Deze post kon niet worden opgeslagen. Controleer je verbinding en probeer het opnieuw.',
    ],
    'discard' => [
        'title' => 'Weggaan zonder op te slaan?',
        'description' => 'Posts die je nog niet hebt opgeslagen, gaan verloren.',
        'action' => 'Weggaan',
    ],
];
