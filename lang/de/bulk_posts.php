<?php

declare(strict_types=1);

return [
    'title' => 'Mehrere Posts',
    'more_options' => 'Weitere Wege, Posts zu erstellen',
    'channels' => [
        'title' => 'Kanäle',
        'description' => 'Jeder Post geht an alle ausgewählten Kanäle.',
        'empty' => 'Verbinde einen Kanal, um mehrere Posts zu erstellen',
    ],
    'files' => [
        'title' => 'Dateien',
        'description' => 'Jede Datei wird ein Post. Sie gehen in dieser Reihenfolge raus.',
        'drop' => 'Bilder, Videos oder PDFs hier ablegen',
        'add' => 'Dateien auswählen',
        'limit' => 'Du kannst bis zu :max Dateien auf einmal hinzufügen.',
    ],
    'post' => [
        'title' => 'Titel',
        'description' => 'Beschreibung',
        'move_up' => 'Nach oben',
        'move_down' => 'Nach unten',
        'remove' => 'Entfernen',
        'saved' => 'Gespeichert',
    ],
    'options' => [
        'title' => 'Kanaloptionen',
        'description' => 'Diese Optionen gelten für alle Posts.',
    ],
    'trial_reel' => [
        'description' => 'Jedes Video geht als Test-Reel an alle ausgewählten Instagram-Kanäle.',
    ],
    'schedule' => [
        'title' => 'Planung',
        'spread' => 'Auf Tage verteilen',
        'spread_hint' => 'Wähle die Anzahl der Posts pro Tag, TryPost verteilt sie gleichmäßig.',
        'queue' => 'Warteschlange nutzen',
        'queue_hint' => 'Jeder Post bekommt die nächste freie Zeit des Kanals.',
        'queue_unavailable' => 'Für die Warteschlange fehlen Posting-Zeiten bei: :channels.',
        'start' => 'Beginnen am',
        'per_day' => 'Posts pro Tag',
        'first_time' => 'Erster Post um',
        'last_time' => 'Letzter Post um',
        'days' => 'Tage',
        'timezone' => 'Zeiten in :timezone',
        'invalid' => 'Wähle mindestens einen Tag und eine letzte Uhrzeit nach der ersten.',
    ],
    'blockers' => [
        'channels' => 'Wähle mindestens einen Kanal.',
        'files' => 'Füge mindestens eine Datei hinzu.',
        'uploads' => 'Warte, bis die Uploads fertig sind, und entferne fehlgeschlagene.',
        'issues' => 'Einige Dateien passen nicht zu einem Kanal. Sieh dir die Hinweise bei den Posts an.',
    ],
    'actions' => [
        'save_drafts' => 'Als Entwürfe speichern',
        'schedule' => 'Planen (:count)',
        'request_approval' => 'Zur Freigabe senden (:count)',
    ],
    'progress' => 'Posts werden gespeichert: :saved von :total',
    'result' => [
        'saved' => 'Gespeicherte Posts: :count',
        'partial' => 'Gespeicherte Posts: :saved von :total. Sieh dir die Meldungen bei den anderen an und versuche es erneut.',
    ],
    'errors' => [
        'save_failed' => 'Dieser Post konnte nicht gespeichert werden. Prüfe deine Verbindung und versuche es erneut.',
    ],
    'discard' => [
        'title' => 'Ohne Speichern verlassen?',
        'description' => 'Noch nicht gespeicherte Posts gehen verloren.',
        'action' => 'Verlassen',
    ],
];
