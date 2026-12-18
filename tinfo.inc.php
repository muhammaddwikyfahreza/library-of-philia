<?php
/**
 * @Created by          : Waris Agung Widodo (ido.alit@gmail.com)
 * @Date                : 2020-01-02 15:12
 * @File name           : tinfo.inc.php
 */

$sysconf['template']['base'] = 'php';
$sysconf['template']['responsive'] = false;

$sysconf['template']['classic_library_subname'] = 0;
$sysconf['template']['classic_slide_transition'] = 'blur';
$sysconf['template']['classic_slide_animation'] = 'none';
$sysconf['template']['classic_slide_delay'] = 5000;
$sysconf['template']['classic_popular_collection'] = 1;
$sysconf['template']['classic_popular_collection_item'] = 6;
$sysconf['template']['classic_new_collection'] = 1;
$sysconf['template']['classic_new_collection_item'] = 6;
$sysconf['template']['classic_top_reader'] = 1;
$sysconf['template']['classic_suggestion'] = 1;
$sysconf['template']['visitor_log_voice'] = 1;
$sysconf['template']['classic_library_disableslide'] = 0;


$sysconf['template']['option'][$sysconf['template']['theme']] = [
    'responsive' => [
        'dbfield' => 'responsive',
        'label' => __('Enable this theme for mobile?'),
        'type' => 'dropdown',
        'default' => 0,
        'data' => [
            [1, __('Yes, please!')],
            [0, __('No, I want use lighweight theme')]
        ]
    ],
    'subtitle' => [
        'dbfield' => 'classic_library_subname',
        'label' => __('Library Sub Name'),
        'type' => 'dropdown',
        'default' => 0,
        'data' => [
            [1, __('Show')],
            [0, __('Hide')]
        ]
    ],
    'disableslide' => [
        'dbfield' => 'classic_library_disableslide',
        'label' => __('Disable Slide'),
        'type' => 'dropdown',
        'default' => 0,
        'data' => [
            [1, __('Yes')],
            [0, __('No')]
        ]
    ],
    'transition' => [
        'dbfield' => 'classic_slide_transition',
        'label' => __('Slide Transition'),
        'type' => 'dropdown',
        'default' => 'fade',
        'data' => [
            ['fade', __('Fade')],
            ['slideLeft', __('Slide Left')],
            ['slideRight', __('Slide Right')],
            ['slideUp', __('Slide Up')],
            ['slideDown', __('Slide Down')],
            ['zoomIn', __('Zoom In')],
            ['burn', __('Burn')],
            ['flash', __('Flash')]
        ]
    ],
    'animation' => [
        'dbfield' => 'classic_slide_animation',
        'label' => __('Slide Animation'),
        'type' => 'dropdown',
        'default' => 'none',
        'data' => [
            ['none', __('None')],
            ['random', 'Random'],
            ['kenburns', 'Kenburns'],
            ['kenburnsUp', 'Kenburns Up'],
            ['kenburnsDown', 'Kenburns Down'],
            ['kenburnsLeft', 'Kenburns Left'],
            ['kenburnsRight', 'Kenburns Right'],
            ['kenburnsUpLeft', 'Kenburns Up-Left'],
            ['kenburnsUpRight', 'Kenburns Up-Right'],
            ['kenburnsDownLeft', 'Kenburns Down-Left'],
            ['kenburnsDownRight', 'Kenburns Down-Right'],
        ]
    ],
    'delay' => [
        'dbfield' => 'classic_slide_delay',
        'label' => __('Delay'),
        'type' => 'text',
        'default' => 5000
    ],
    'popular-collection' => [
        'dbfield' => 'classic_popular_collection',
        'label' => __('Popular Collection'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => [
            [1, __('Show')],
            [0, __('Hide')]
        ]
    ],
    'popular-collection-item' => [
        'dbfield' => 'classic_popular_collection_item',
        'label' => __('Popular Items'),
        'type' => 'text',
        'default' => 6
    ],
    'new-collection' => [
        'dbfield' => 'classic_new_collection',
        'label' => __('New Collection'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => [
            [1, __('Show')],
            [0, __('Hide')]
        ]
    ],
    'new-collection-item' => [
        'dbfield' => 'classic_new_collection_item',
        'label' => __('New Items'),
        'type' => 'text',
        'default' => 6
    ],
    'top-reader' => [
        'dbfield' => 'classic_top_reader',
        'label' => __('Top Reader'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => [
            [1, __('Show')],
            [0, __('Hide')]
        ]
    ],
    'suggestion' => [
        'dbfield' => 'classic_suggestion',
        'label' => __('Suggestion'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => [
            [1, __('Show')],
            [0, __('Hide')]
        ]
    ],
    'visitor_voice' => [
        'dbfield' => 'visitor_log_voice',
        'label' => __('Visitor log voice'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => [
            [1, __('Enable')],
            [0, __('Disable')]
        ]
    ],
];
