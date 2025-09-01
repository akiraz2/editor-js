<?php
return [
    'config' => [
        'tools' => [
            'paragraph' => [
                'text' => [
                    'type' => 'string',
                    'allowedTags' => 'i,b,a[href],code[class],mark[class]',
                ],
            ],
            'header' => [
                'text' => [
                    'type' => 'string',
                    'allowedTags' => 'a[href],mark[class]',
                ],
                'level' => [1, 2, 3, 4, 5, 6],
            ],
            'list' => [
                'style' => [
                    'type' => 'string',
                    'canBeOnly' => ['ordered', 'unordered', 'checklist'],
                ],
                'meta' => [
                    'type' => 'array',
                    'data' => [
                        'start' => [
                            'required' => false,
                            'type' => 'integer',
                        ],
                        'checked' => [
                            'required' => false,
                            'type' => 'boolean',
                        ],
                        'counterType' => [
                            'type' => 'string',
                            'required' => false,
                            'canBeOnly' => ['numeric', 'lower-roman', 'upper-roman', 'lower-alpha', 'upper-alpha']
                        ]
                    ]
                ],
                'items' => [
                    'type' => 'array',
                    'data' => [
                        '-' => [
                            'type' => 'array',
                            'data' => [
                                'content' => [
                                    'type' => 'string',
                                ],
                                'meta' => [
                                    'type' => 'array',
                                    'data' => []
                                ],
                                'items' => [
                                    'type' => 'array',
                                    'data' => []
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'linkTool' => [
                'link' => 'string',
                'meta' => [
                    'type' => 'array',
                    'data' => [
                        'title' => [
                            'type' => 'string',
                        ],
                        'description' => [
                            'type' => 'string',
                        ],
                        'url' => [
                            'type' => 'string',
                            'required' => false,
                        ],
                        'domain' => [
                            'type' => 'string',
                            'required' => false,
                        ],
                        'image' => [
                            'type' => 'array',
                            'required' => false,
                            'data' => [
                                'url' => [
                                    'type' => 'string',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'image' => [
                'file' => [
                    'type' => 'array',
                    'required' => true,
                    'data' => [
                        'width' => [
                            'type' => 'integer',
                            'required' => false,
                        ],
                        'height' => [
                            'type' => 'integer',
                            'required' => false,
                        ],
                        'url' => 'string',
                    ],
                ],
                'caption' => [
                    'type' => 'string',
                    'required' => false,
                    'allow_null' => true,
                    'allowedTags' => 'i,b,a[href],code[class],mark[class]',
                ],
                'withBorder' => 'boolean',
                'withBackground' => 'boolean',
                'stretched' => 'boolean',
            ],
            'table' => [
                'withHeadings' => 'boolean',
                'stretched' => 'boolean',
                'content' => [
                    'type' => 'array',
                    'data' => [
                        '-' => [
                            'type' => 'array',
                            'data' => [
                                '-' => [
                                    'type' => 'string',
                                    'allowedTags' => 'i,b,a[href],code[class],mark[class]',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'quote' => [
                'text' => [
                    'type' => 'string',
                    'allowedTags' => 'i,b,a[href],code[class],mark[class]',
                ],
                'caption' => [
                    'type' => 'string',
                    'required' => false,
                    'allow_null' => true,
                    'allowedTags' => 'i,b,a[href],code[class],mark[class]',
                ],
                'alignment' => [
                    0 => 'left',
                    1 => 'center',
                ],
            ],
            'code' => [
                'code' => [
                    'type' => 'string',
                    'required' => false,
                    'allow_null' => true,
                    'allowedTags' => '*',
                ],
            ],
            'delimiter' => [],
            'raw' => [
                'html' => [
                    'type' => 'string',
                    'allowedTags' => '*',
                ],
            ],
            'checklist' => [
                'items' => [
                    'type' => 'array',
                    'data' => [
                        '-' => [
                            'type' => 'array',
                            'data' => [
                                'text' => [
                                    'type' => 'string',
                                    'allowedTags' => 'i,b,a[href],code[class],mark[class]',
                                ],
                                'checked' => 'boolean',
                            ],
                        ],
                    ],
                ],
            ],
            // 'attaches'  => [
            //     'file'  => [
            //         'type' => 'array',
            //         'data' => [
            //             'url'       => 'string',
            //             'size'      => 'integer',
            //             'name'      => 'string',
            //             'extension' => 'string',
            //         ],
            //     ],
            //     'title' => 'string',
            // ]
            'embed' => [
                'service' => 'string',
                'source' => 'string',
                'embed' => 'string',
                'width' => 'integer',
                'height' => 'integer',
                'caption' => 'string',
            ],
        ],
    ],
];