<?php

declare(strict_types=1);

return [
    'title' => '批量发布',
    'more_options' => '其他创建方式',
    'channels' => [
        'title' => '频道',
        'description' => '每篇帖子都会发布到您选择的所有频道。',
        'empty' => '连接频道以批量创建帖子',
    ],
    'files' => [
        'title' => '文件',
        'description' => '每个文件对应一篇帖子，按此处的顺序发布。',
        'drop' => '将图片、视频或 PDF 拖放到此处',
        'add' => '选择文件',
        'limit' => '一次最多可添加 :max 个文件。',
    ],
    'post' => [
        'title' => '标题',
        'description' => '描述',
        'move_up' => '上移',
        'move_down' => '下移',
        'remove' => '移除',
        'saved' => '已保存',
    ],
    'options' => [
        'title' => '频道选项',
        'description' => '这些选项适用于所有帖子。',
    ],
    'trial_reel' => [
        'description' => '每个视频都会以试播 Reels 的形式发布到您选择的所有 Instagram 频道。',
    ],
    'schedule' => [
        'title' => '排期',
        'spread' => '分散到多天',
        'spread_hint' => '选择每天发布的数量，TryPost 会均匀安排时间。',
        'queue' => '使用队列',
        'queue_hint' => '每篇帖子占用频道的下一个空闲发布时间。',
        'queue_unavailable' => '要使用队列，请为以下频道设置发布时间：:channels',
        'start' => '开始日期',
        'per_day' => '每天帖子数',
        'first_time' => '第一篇时间',
        'last_time' => '最后一篇时间',
        'days' => '星期',
        'timezone' => '时区：:timezone',
        'invalid' => '请至少选择一天，且最后时间要晚于第一篇时间。',
    ],
    'blockers' => [
        'channels' => '请至少选择一个频道。',
        'files' => '请至少添加一个文件。',
        'uploads' => '请等待上传完成，并移除上传失败的文件。',
        'issues' => '部分文件不符合频道要求，请查看帖子上的提示。',
    ],
    'actions' => [
        'save_drafts' => '保存为草稿',
        'schedule' => '安排发布（:count）',
        'request_approval' => '提交审批（:count）',
    ],
    'progress' => '正在保存帖子：:saved / :total',
    'result' => [
        'saved' => '已保存帖子：:count',
        'partial' => '已保存帖子：:saved / :total。请查看其余帖子的提示后重试。',
    ],
    'errors' => [
        'save_failed' => '无法保存此帖子。请检查网络连接后重试。',
    ],
    'discard' => [
        'title' => '不保存就离开吗？',
        'description' => '尚未保存的帖子将会丢失。',
        'action' => '离开',
    ],
];
