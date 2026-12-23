<?php

declare(strict_types=1);

return [
    'title' => 'Toplu gönderiler',
    'more_options' => 'Gönderi oluşturmanın diğer yolları',
    'channels' => [
        'title' => 'Kanallar',
        'description' => 'Her gönderi seçtiğin tüm kanallara gider.',
        'empty' => 'Toplu gönderi oluşturmak için bir kanal bağla',
    ],
    'files' => [
        'title' => 'Dosyalar',
        'description' => 'Her dosya bir gönderi olur. Buradaki sırayla yayınlanırlar.',
        'drop' => 'Görsel, video veya PDF\'lerini buraya bırak',
        'add' => 'Dosya seç',
        'limit' => 'Tek seferde en fazla :max dosya ekleyebilirsin.',
    ],
    'post' => [
        'title' => 'Başlık',
        'description' => 'Açıklama',
        'move_up' => 'Yukarı taşı',
        'move_down' => 'Aşağı taşı',
        'remove' => 'Kaldır',
        'saved' => 'Kaydedildi',
    ],
    'options' => [
        'title' => 'Kanal seçenekleri',
        'description' => 'Bu seçenekler tüm gönderiler için geçerlidir.',
    ],
    'trial_reel' => [
        'description' => 'Her video, seçtiğin tüm Instagram kanallarında deneme Reels olarak yayınlanır.',
    ],
    'schedule' => [
        'title' => 'Planlama',
        'spread' => 'Günlere yay',
        'spread_hint' => 'Günde kaç gönderi çıkacağını seç, TryPost onları eşit aralıklarla dağıtsın.',
        'queue' => 'Kuyruğu kullan',
        'queue_hint' => 'Her gönderi kanalın bir sonraki boş saatini alır.',
        'queue_unavailable' => 'Kuyruğu kullanmak için şu kanallara yayın saati ekle: :channels.',
        'start' => 'Başlangıç',
        'per_day' => 'Günlük gönderi',
        'first_time' => 'İlk gönderi saati',
        'last_time' => 'Son gönderi saati',
        'days' => 'Günler',
        'timezone' => 'Saatler: :timezone',
        'invalid' => 'En az bir gün ve ilk saatten sonra bir son saat seç.',
    ],
    'blockers' => [
        'channels' => 'En az bir kanal seç.',
        'files' => 'En az bir dosya ekle.',
        'uploads' => 'Yüklemelerin bitmesini bekle ve başarısız olanları kaldır.',
        'issues' => 'Bazı dosyalar bir kanala uymuyor. Gönderilerdeki uyarılara bak.',
    ],
    'actions' => [
        'save_drafts' => 'Taslak olarak kaydet',
        'schedule' => 'Planla (:count)',
        'request_approval' => 'Onaya gönder (:count)',
    ],
    'progress' => 'Gönderiler kaydediliyor: :saved / :total',
    'result' => [
        'saved' => 'Kaydedilen gönderiler: :count',
        'partial' => 'Kaydedilen gönderiler: :saved / :total. Diğerlerindeki mesajlara bakıp tekrar dene.',
    ],
    'errors' => [
        'save_failed' => 'Bu gönderi kaydedilemedi. Bağlantını kontrol edip tekrar dene.',
    ],
    'discard' => [
        'title' => 'Kaydetmeden çıkılsın mı?',
        'description' => 'Henüz kaydetmediğin gönderiler kaybolacak.',
        'action' => 'Çık',
    ],
];
