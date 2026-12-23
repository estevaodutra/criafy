<?php

declare(strict_types=1);

return [
    'title' => 'Posts en lot',
    'more_options' => 'Autres façons de créer des posts',
    'channels' => [
        'title' => 'Canaux',
        'description' => 'Chaque post part sur tous les canaux choisis.',
        'empty' => 'Connectez un canal pour créer des posts en lot',
    ],
    'files' => [
        'title' => 'Fichiers',
        'description' => 'Chaque fichier devient un post. Ils partent dans l\'ordre affiché ici.',
        'drop' => 'Déposez vos images, vidéos ou PDF ici',
        'add' => 'Choisir des fichiers',
        'limit' => 'Vous pouvez ajouter jusqu\'à :max fichiers à la fois.',
    ],
    'post' => [
        'title' => 'Titre',
        'description' => 'Description',
        'move_up' => 'Monter',
        'move_down' => 'Descendre',
        'remove' => 'Retirer',
        'saved' => 'Enregistré',
    ],
    'options' => [
        'title' => 'Options des canaux',
        'description' => 'Ces options s\'appliquent à tous les posts.',
    ],
    'trial_reel' => [
        'description' => 'Chaque vidéo part en reel test sur tous les canaux Instagram choisis.',
    ],
    'schedule' => [
        'title' => 'Programmation',
        'spread' => 'Répartir sur plusieurs jours',
        'spread_hint' => 'Choisissez le nombre de posts par jour, TryPost les espace régulièrement.',
        'queue' => 'Utiliser la file',
        'queue_hint' => 'Chaque post prend le prochain horaire libre du canal.',
        'queue_unavailable' => 'Pour utiliser la file, définissez des horaires pour : :channels.',
        'start' => 'Commencer le',
        'per_day' => 'Posts par jour',
        'first_time' => 'Premier post à',
        'last_time' => 'Dernier post à',
        'days' => 'Jours',
        'timezone' => 'Horaires : :timezone',
        'invalid' => 'Choisissez au moins un jour et une dernière heure après la première.',
    ],
    'blockers' => [
        'channels' => 'Choisissez au moins un canal.',
        'files' => 'Ajoutez au moins un fichier.',
        'uploads' => 'Attendez la fin des envois et retirez ceux qui ont échoué.',
        'issues' => 'Certains fichiers ne conviennent pas à un canal. Voyez les avertissements sur les posts.',
    ],
    'actions' => [
        'save_drafts' => 'Garder en brouillons',
        'schedule' => 'Programmer (:count)',
        'request_approval' => 'Demander l\'approbation (:count)',
    ],
    'progress' => 'Enregistrement des posts : :saved sur :total',
    'result' => [
        'saved' => 'Posts enregistrés : :count',
        'partial' => 'Posts enregistrés : :saved sur :total. Lisez les messages sur les autres et réessayez.',
    ],
    'errors' => [
        'save_failed' => 'Impossible d\'enregistrer ce post. Vérifiez votre connexion et réessayez.',
    ],
    'discard' => [
        'title' => 'Quitter sans enregistrer ?',
        'description' => 'Les posts pas encore enregistrés seront perdus.',
        'action' => 'Quitter',
    ],
];
