<?php
return [
    'STRING_VALUE_TYPE' => [
        [
            'type' => 'TextBox',
            'size' => [
                'single' => [
                    'userSize' => 255, // bytes
                    'fieldSize' => 286, // bytes
                ],
                'multiple' => [
                    'userSize' => 255, // bytes
                    'fieldSize' => 286, // bytes
                ]
            ],
        ],
        [
            'type' => 'TextArea',
            'size' => [
                'single' => [
                    'userSize' => 1028, // bytes
                    'fieldSize' => 1058, // bytes
                ],
                'multiple' => [
                    'userSize' => 1028, // bytes
                    'fieldSize' => 1058, // bytes
                ]
            ]
        ],
        [
            'type' => 'Editor',
            'size' => [
                'single' => [
                    'userSize' => 2056, // bytes
                    'fieldSize' => 2086, // bytes
                ],
                'multiple' => [
                    'userSize' => 2056, // bytes
                    'fieldSize' => 2086, // bytes
                ],
            ],
        ]
    ],
    'NUMBER_MEASURE_TYPE' => [
        [
            'type' => 'NonCommaSeperator',
            'size' => [
                'single' => [
                    'userSize' => 100, // bytes
                    'fieldSize' => 160, // bytes
                ],
                'multiple' => [
                    'userSize' => 100, // bytes
                    'fieldSize' => 160, // bytes
                ],
            ],
        ],
        [
            'type' => 'CommaSeparator',
            'size' => [
                'single' => [
                    'userSize' => 100, // bytes
                    'fieldSize' => 160, // bytes
                ],
                'multiple' => [
                    'userSize' => 100, // bytes
                    'fieldSize' => 160, // bytes
                ],
            ],
        ],
        [
            'type' => 'timestamp',
            'size' => [
                'single' => [
                    'userSize' => 10, // bytes
                    'fieldSize' => 70, // bytes
                ],
                'multiple' => [
                    'userSize' => 100, // bytes
                    'fieldSize' => 160, // bytes
                ],
            ],
        ],
    ],
    'NUMBER_TYPE' => [
        [
            'type' => 'NonCommaSeperator',
            'size' => [
                'single' => [
                    'userSize' => 50, // bytes
                    'fieldSize' => 80, // bytes
                ],
                'multiple' => [
                    'userSize' => 50, // bytes
                    'fieldSize' => 80, // bytes
                ],
            ],
        ],
        [
            'type' => 'CommaSeparator',
            'size' => [
                'single' => [
                    'userSize' => 50, // bytes
                    'fieldSize' => 80, // bytes
                ],
                'multiple' => [
                    'userSize' => 50, // bytes
                    'fieldSize' => 80, // bytes
                ],
            ],
        ],
        [
            'type' => 'timestamp',
            'size' => [
                'single' => [
                    'userSize' => 10, // bytes
                    'fieldSize' => 70, // bytes
                ],
                'multiple' => [
                    'userSize' => 100, // bytes
                    'fieldSize' => 160, // bytes
                ],
            ],
        ]
    ],
    'CONTROLLED_VALUE_TYPE' => [
        [
            'type' => 'DropdownList',
            'size' => [
                'single' => [
                    'userSize' => 255, // bytes
                    'fieldSize' => 286, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
        [
            'type' => 'CheckBox',
            'size' => [
                'single' => [
                    'userSize' => 255, // bytes
                    'fieldSize' => 286, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
        [
            'type' => 'RadioButton',
            'size' => [
                'single' => [
                    'userSize' => 30, // bytes
                    'fieldSize' => 60, // bytes
                ],
                'multiple' => [
                    'userSize' => 30, // bytes
                    'fieldSize' => 60, // bytes
                ],
            ],
        ],
    ],
    'IMAGE_TYPE' => [
        [
            'type' => 'Image',
            'size' => [
                'single' => [
                    'userSize' => 25, // bytes
                    'fieldSize' => 55, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
    ],
    'VIDEO_TYPE' => [
        [
            'type' => 'Video',
            'size' => [
                'single' => [
                    'userSize' => 25, // bytes
                    'fieldSize' => 55, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
    ],
    'AUDIO_TYPE' => [
        [
            'type' => 'Audio',
            'size' => [
                'single' => [
                    'userSize' => 25, // bytes
                    'fieldSize' => 55, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
    ],
    'DOCUMENT_TYPE' => [
        [
            'type' => 'Document',
            'size' => [
                'single' => [
                    'userSize' => 25, // bytes
                    'fieldSize' => 55, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
    ],
    'FILE_TYPE' => [
        [
            'type' => 'File',
            'size' => [
                'single' => [
                    'userSize' => 25, // bytes
                    'fieldSize' => 55, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
    ],
    'DATE_TYPE' => [
        [
            'type' => 'Date',
            'size' => [
                'single' => [
                    'userSize' => 15, // bytes
                    'fieldSize' => 45, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
        [
            'type' => 'TextBox',
            'size' => [
                'single' => [
                    'userSize' => 30, // bytes
                    'fieldSize' => 60, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
    ],
    'TIME_TYPE' => [
        [
            'type' => 'Time',
            'size' => [
                'single' => [
                    'userSize' => 15, // bytes
                    'fieldSize' => 45, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
    ],
    'DATE_TIME_TYPE' => [
        [
            'type' => 'DateTime',
            'size' => [
                'single' => [
                    'userSize' => 25, // bytes
                    'fieldSize' => 55, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
        [
            'type' => 'TextBox',
            'size' => [
                'single' => [
                    'userSize' => 25, // bytes
                    'fieldSize' => 55, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
    ],
    'LAT_LONG_TYPE' => [
        [
            'type' => 'Map',
            'size' => [
                'single' => [
                    'userSize' => 42, // bytes
                    'fieldSize' => 72, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
    ],
    'URL_TYPE' => [
        [
            'type' => 'TextBox',
            'size' => [
                'single' => [
                    'userSize' => 255, // bytes
                    'fieldSize' => 286, // bytes
                ],
                'multiple' => [
                    'userSize' => 255, // bytes
                    'fieldSize' => 286, // bytes
                ],
            ],
        ],
    ],
    'BOOLEAN_TYPE' => [
        [
            'type' => 'RadioButton',
            'size' => [
                'single' => [
                    'userSize' => 5, // bytes
                    'fieldSize' => 30, // bytes
                ],
                'multiple' => [
                    'userSize' => 5, // bytes
                    'fieldSize' => 30, // bytes
                ],
            ],
        ],
        [
            'type' => 'DropdownList',
            'size' => [
                'single' => [
                    'userSize' => 5, // bytes
                    'fieldSize' => 30, // bytes
                ],
                'multiple' => [
                    'userSize' => 5, // bytes
                    'fieldSize' => 30, // bytes
                ],
            ],
        ],
    ],
    'LONG_TEXT_TYPE' => [
        [
            'type' => 'Editor',
            'size' => [
                'single' => [
                    'userSize' => 0, // bytes
                    'fieldSize' => 0, // bytes
                ],
                'multiple' => [
                    'userSize' => 0, // bytes
                    'fieldSize' => 0, // bytes
                ],
            ]
        ],
        [
            'type' => 'TextBox',
            'size' => [
                'single' => [
                    'userSize' => 0, // bytes
                    'fieldSize' => 0, // bytes
                ],
                'multiple' => [
                    'userSize' => 0, // bytes
                    'fieldSize' => 0, // bytes
                ]
            ],
        ],
        [
            'type' => 'TextArea',
            'size' => [
                'single' => [
                    'userSize' => 0, // bytes
                    'fieldSize' => 0, // bytes
                ],
                'multiple' => [
                    'userSize' => 0, // bytes
                    'fieldSize' => 0, // bytes
                ]
            ]
        ],
    ],
    'BARCODE_TYPE' => [
        [
            'type' => 'TextBox',
            'size' => [
                'single' => [
                    'userSize' => 128, // bytes
                    'fieldSize' => 158, // bytes
                ],
                'multiple' => [
                    'userSize' => 128, // bytes
                    'fieldSize' => 158, // bytes
                ],
            ],
        ],
        [
            'type' => 'TextArea',
            'size' => [
                'single' => [
                    'userSize' => 255, // bytes
                    'fieldSize' => 286, // bytes
                ],
                'multiple' => [
                    'userSize' => 255, // bytes
                    'fieldSize' => 286, // bytes
                ],
            ],
        ],
    ],
    'MEASURE_RANGE_TYPE' => [
        [
            'type' => 'NonCommaSeperator',
            'size' => [
                'single' => [
                    'userSize' => 100, // bytes
                    'fieldSize' => 160, // bytes
                ],
                'multiple' => [
                    'userSize' => 100, // bytes
                    'fieldSize' => 160, // bytes
                ],
            ],
        ],
        [
            'type' => 'CommaSeparator',
            'size' => [
                'single' => [
                    'userSize' => 100, // bytes
                    'fieldSize' => 160, // bytes
                ],
                'multiple' => [
                    'userSize' => 100, // bytes
                    'fieldSize' => 160, // bytes
                ],
            ],
        ],
    ],
    'TIME_TYPE' => [
        [
            'type' => 'Time',
            'size' => [
                'single' => [
                    'userSize' => 15, // bytes
                    'fieldSize' => 45, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
        [
            'type' => 'TimeToSecond',
            'size' => [
                'single' => [
                    'userSize' => 15, // bytes
                    'fieldSize' => 45, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
        [
            'type' => 'TextBox',
            'size' => [
                'single' => [
                    'userSize' => 15, // bytes
                    'fieldSize' => 45, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
    ],
    'JSON_TYPE' => [
        [
            'type' => 'TextArea',
            'size' => [
                'single' => [
                    'userSize' => 2056, // bytes
                    'fieldSize' => 2086, // bytes
                ],
                'multiple' => [
                    'userSize' => 2056, // bytes
                    'fieldSize' => 2086, // bytes
                ]
            ]
        ],
        [
            'type' => 'CodeEditor',
            'size' => [
                'single' => [
                    'userSize' => 2056, // bytes
                    'fieldSize' => 2086, // bytes
                ],
                'multiple' => [
                    'userSize' => 2056, // bytes
                    'fieldSize' => 2086, // bytes
                ]
            ]
        ],
    ],
    'TIMESTAMP_TYPE' => [
        [
            'type' => 'TextBox',
            'size' => [
                'single' => [
                    'userSize' => 15, // bytes
                    'fieldSize' => 45, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ],
        [
            'type' => 'Datepicker',
            'size' => [
                'single' => [
                    'userSize' => 15, // bytes
                    'fieldSize' => 45, // bytes
                ],
                'multiple' => [
                    'userSize' => 512, // bytes
                    'fieldSize' => 542, // bytes
                ],
            ],
        ]
    ],

];

