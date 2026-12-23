<?php

declare(strict_types=1);

return [
    'title' => '一括投稿',
    'more_options' => 'ほかの作成方法',
    'channels' => [
        'title' => 'チャンネル',
        'description' => '各投稿は、選んだすべてのチャンネルに送られます。',
        'empty' => '一括投稿を作成するにはチャンネルを接続してください',
    ],
    'files' => [
        'title' => 'ファイル',
        'description' => '1つのファイルが1つの投稿になり、この順番で公開されます。',
        'drop' => '画像、動画、PDFをここにドロップ',
        'add' => 'ファイルを選択',
        'limit' => '一度に追加できるファイルは:max件までです。',
    ],
    'post' => [
        'title' => 'タイトル',
        'description' => '説明',
        'move_up' => '上へ移動',
        'move_down' => '下へ移動',
        'remove' => '削除',
        'saved' => '保存済み',
    ],
    'options' => [
        'title' => 'チャンネルの設定',
        'description' => 'この設定はすべての投稿に適用されます。',
    ],
    'trial_reel' => [
        'description' => '各動画は、選んだすべてのInstagramチャンネルにトライアルリールとして投稿されます。',
    ],
    'schedule' => [
        'title' => 'スケジュール',
        'spread' => '日ごとに分散',
        'spread_hint' => '1日の投稿数を選ぶと、TryPostが均等な間隔で配置します。',
        'queue' => 'キューを使う',
        'queue_hint' => '各投稿は、チャンネルの次に空いている投稿時間に入ります。',
        'queue_unavailable' => 'キューを使うには、次のチャンネルの投稿時間を設定してください：:channels',
        'start' => '開始日',
        'per_day' => '1日の投稿数',
        'first_time' => '最初の投稿時刻',
        'last_time' => '最後の投稿時刻',
        'days' => '曜日',
        'timezone' => 'タイムゾーン：:timezone',
        'invalid' => '曜日を1つ以上選び、最後の時刻を最初の時刻より後にしてください。',
    ],
    'blockers' => [
        'channels' => 'チャンネルを1つ以上選んでください。',
        'files' => 'ファイルを1つ以上追加してください。',
        'uploads' => 'アップロードの完了を待ち、失敗したものは削除してください。',
        'issues' => 'チャンネルに合わないファイルがあります。投稿の警告を確認してください。',
    ],
    'actions' => [
        'save_drafts' => '下書きに保存',
        'schedule' => '予約する（:count）',
        'request_approval' => '承認を依頼（:count）',
    ],
    'progress' => '投稿を保存中：:saved / :total',
    'result' => [
        'saved' => '保存した投稿：:count',
        'partial' => '保存した投稿：:saved / :total。残りの投稿のメッセージを確認して、もう一度お試しください。',
    ],
    'errors' => [
        'save_failed' => 'この投稿を保存できませんでした。接続を確認して、もう一度お試しください。',
    ],
    'discard' => [
        'title' => '保存せずに移動しますか？',
        'description' => 'まだ保存していない投稿は失われます。',
        'action' => '移動する',
    ],
];
