<?php

declare(strict_types=1);

return [
    'title' => 'Posty zbiorczo',
    'more_options' => 'Inne sposoby tworzenia postów',
    'channels' => [
        'title' => 'Kanały',
        'description' => 'Każdy post trafia na wszystkie wybrane kanały.',
        'empty' => 'Połącz kanał, aby tworzyć posty zbiorczo',
    ],
    'files' => [
        'title' => 'Pliki',
        'description' => 'Każdy plik to osobny post. Wychodzą w tej kolejności.',
        'drop' => 'Upuść tutaj obrazy, filmy lub pliki PDF',
        'add' => 'Wybierz pliki',
        'limit' => 'Możesz dodać do :max plików naraz.',
    ],
    'post' => [
        'title' => 'Tytuł',
        'description' => 'Opis',
        'move_up' => 'W górę',
        'move_down' => 'W dół',
        'remove' => 'Usuń',
        'saved' => 'Zapisano',
    ],
    'options' => [
        'title' => 'Opcje kanałów',
        'description' => 'Te opcje dotyczą wszystkich postów.',
    ],
    'trial_reel' => [
        'description' => 'Każdy film trafia jako rolka testowa na wszystkie wybrane kanały na Instagramie.',
    ],
    'schedule' => [
        'title' => 'Harmonogram',
        'spread' => 'Rozłóż na dni',
        'spread_hint' => 'Wybierz liczbę postów dziennie, a TryPost rozłoży je równomiernie.',
        'queue' => 'Użyj kolejki',
        'queue_hint' => 'Każdy post zajmuje najbliższy wolny termin kanału.',
        'queue_unavailable' => 'Aby użyć kolejki, ustaw godziny publikacji dla: :channels.',
        'start' => 'Zacznij od',
        'per_day' => 'Posty dziennie',
        'first_time' => 'Pierwszy post o',
        'last_time' => 'Ostatni post o',
        'days' => 'Dni',
        'timezone' => 'Godziny w strefie :timezone',
        'invalid' => 'Wybierz co najmniej jeden dzień i ostatnią godzinę późniejszą niż pierwsza.',
    ],
    'blockers' => [
        'channels' => 'Wybierz co najmniej jeden kanał.',
        'files' => 'Dodaj co najmniej jeden plik.',
        'uploads' => 'Poczekaj na koniec przesyłania i usuń pliki, których nie udało się przesłać.',
        'issues' => 'Niektóre pliki nie pasują do kanału. Sprawdź ostrzeżenia przy postach.',
    ],
    'actions' => [
        'save_drafts' => 'Zapisz jako szkice',
        'schedule' => 'Zaplanuj (:count)',
        'request_approval' => 'Wyślij do akceptacji (:count)',
    ],
    'progress' => 'Zapisywanie postów: :saved z :total',
    'result' => [
        'saved' => 'Zapisane posty: :count',
        'partial' => 'Zapisane posty: :saved z :total. Sprawdź komunikaty przy pozostałych i spróbuj ponownie.',
    ],
    'errors' => [
        'save_failed' => 'Nie udało się zapisać tego posta. Sprawdź połączenie i spróbuj ponownie.',
    ],
    'discard' => [
        'title' => 'Wyjść bez zapisywania?',
        'description' => 'Niezapisane posty zostaną utracone.',
        'action' => 'Wyjdź',
    ],
];
