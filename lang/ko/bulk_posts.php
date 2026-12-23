<?php

declare(strict_types=1);

return [
    'title' => '대량 게시물',
    'more_options' => '게시물을 만드는 다른 방법',
    'channels' => [
        'title' => '채널',
        'description' => '각 게시물은 선택한 모든 채널에 게시됩니다.',
        'empty' => '게시물을 대량으로 만들려면 채널을 연결하세요',
    ],
    'files' => [
        'title' => '파일',
        'description' => '파일 하나가 게시물 하나가 되며, 이 순서대로 게시됩니다.',
        'drop' => '이미지, 동영상 또는 PDF를 여기에 놓으세요',
        'add' => '파일 선택',
        'limit' => '한 번에 최대 :max개의 파일을 추가할 수 있습니다.',
    ],
    'post' => [
        'title' => '제목',
        'description' => '설명',
        'move_up' => '위로 이동',
        'move_down' => '아래로 이동',
        'remove' => '제거',
        'saved' => '저장됨',
    ],
    'options' => [
        'title' => '채널 옵션',
        'description' => '이 옵션은 모든 게시물에 적용됩니다.',
    ],
    'trial_reel' => [
        'description' => '각 동영상은 선택한 모든 Instagram 채널에 체험판 릴스로 게시됩니다.',
    ],
    'schedule' => [
        'title' => '일정',
        'spread' => '여러 날에 나누기',
        'spread_hint' => '하루 게시물 수를 고르면 TryPost가 고른 간격으로 배치합니다.',
        'queue' => '대기열 사용',
        'queue_hint' => '각 게시물이 채널의 다음 빈 게시 시간에 들어갑니다.',
        'queue_unavailable' => '대기열을 사용하려면 다음 채널의 게시 시간을 설정하세요: :channels',
        'start' => '시작일',
        'per_day' => '하루 게시물 수',
        'first_time' => '첫 게시물 시간',
        'last_time' => '마지막 게시물 시간',
        'days' => '요일',
        'timezone' => '시간대: :timezone',
        'invalid' => '요일을 하나 이상 고르고 마지막 시간을 첫 시간보다 늦게 설정하세요.',
    ],
    'blockers' => [
        'channels' => '채널을 하나 이상 선택하세요.',
        'files' => '파일을 하나 이상 추가하세요.',
        'uploads' => '업로드가 끝날 때까지 기다리고 실패한 파일은 제거하세요.',
        'issues' => '일부 파일이 채널에 맞지 않습니다. 게시물의 경고를 확인하세요.',
    ],
    'actions' => [
        'save_drafts' => '초안으로 저장',
        'schedule' => '예약 (:count)',
        'request_approval' => '승인 요청 (:count)',
    ],
    'progress' => '게시물 저장 중: :saved / :total',
    'result' => [
        'saved' => '저장된 게시물: :count',
        'partial' => '저장된 게시물: :saved / :total. 나머지 게시물의 메시지를 확인하고 다시 시도하세요.',
    ],
    'errors' => [
        'save_failed' => '이 게시물을 저장하지 못했습니다. 연결을 확인하고 다시 시도하세요.',
    ],
    'discard' => [
        'title' => '저장하지 않고 나갈까요?',
        'description' => '아직 저장하지 않은 게시물은 사라집니다.',
        'action' => '나가기',
    ],
];
