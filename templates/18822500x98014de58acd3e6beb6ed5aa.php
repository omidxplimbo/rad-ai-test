<?php

/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "18822500x98014de58acd3e6beb6ed5aa";
$config = [
    'business_id' => 21898,
    'tree' => [
        'root' => 3347,
        'rootName' => 'دسته بندی پیش فرض',

        'business' => '6467',
        'product' => '-',
        'service' => '6496',
        'entertainment' => '6503',
        'collection' => '6498',
        'competition' => '-',
        'movie' => '6505'
    ],
    "ticketTemplate" => 34084,

    "elasticIndex" => "bank_qc_index",
    "elasticNode" => "bank_qc_node",

    'core' => 'https://sandbox.pod.ir/srv/basic-platform/',
    //  'core' => 'http://sandbox.pod.ir:8080/',
    "service" => "https://sandbox.pod.ir/srv/basic-platform/",
    //  "service" => "http://sandbox.pod.ir:8080/",
    "sso" => "https://accounts.pod.ir/oauth2/",

    "homat" => "http://85.133.232.226:12540/homat-api-test/",
    "podspace" => "http://sandbox.podspace.ir:8080/api/",

    "sso" => "https://accounts.pod.ir/oauth2/",
    "sso_service" => "https://accounts.pod.ir/",
    "client_id" => $client_id,
    "client_secret" => "b325e4435eba4b73",
    "api_token" => "91a8167a373f4c969157c1b239138215",
    "full_access_users" => [
    
    ],
    'privateKey' => '<RSAKeyValue><Modulus>ALRNw2qO2vTtmZZqLtm06HSS0ZmNim4zL/deBxP5ztaDVrUDS4jZ0suNVEb2YTD8MuFq++xkyvYNBD00GHQlg/JSgm8wkHMYICzCThyBnW7d+8+cdpTwDWkHz7MBrQP1nNZvkKCxen9YHYJaJ5ULoHqbCsREjO2Bfw9JAh1UWwgU3y/fkG+D0XgYDpjZGDzPUcdlSsToI2sVT1ARgCMmedpwM4J74ritP8MvTfU6u3DjyXKUaM572I/Y1cqhC3aoGupTC2vsUi3ECoF0jdppaZ55YuPYdmMm8c3TaeCvL7CpU+h5YCmZm7kSitvEx1DTELG0A7ioUcZXwISmFdV2lq8=</Modulus><Exponent>AQAB</Exponent><P>AO0xBl1cPnIuBdLT2sJ4v1PGwENVwPJrc++e+u5IB6orgi259u/1vgfVWbaiH49Y5ESinOxrubNytTVhOy+l9REWgrLIzuz5wAnjR6iMIq1HSFQXVbsQIHFtzdnF/8aBCudOkH43Ep9RmKWsCTvd07mc8zOBe5dX4T1ufmqkJK1X</P><Q>AMKZ65pXOp6f/yixzDFP4L2rKSw2GQVRuIvcU3gMtZ6d0VBU7iq2gwX1lD6GSQpkKeTAbMnm9msqz9OkTldlc2aFdsol5MlHXmMd3PDBaLzr3PJShrw9JiFMwUH1rnXPlcSmbDsfhUTgL9y2KE3Ptd620Jv5FeSHUG4HtXbJI7Jp</Q><DP>AML0l8Gm7yDUWS8HuPg9XS1T4HW4B2Z6EYn0B1ZRWBNzvYUuJBzpxK8Vmq61pPEi5ETRz9+3T6SCdRUR/R7V7o+EDBs9WG+JfGHkMOMFg/8e5wFPSMT/pVr2IMuNpgUXzcl/Vt6XD7Rp0ejidZiCZONccL12AQrNTbI7nqaykf7z</DP><DQ>PBQbCc5OWbSZqO2jVcIMZ2IVVwHonZzKNduypUh/NdYRThS6ZtNsBgX4W4lHuX6M9IN30qmMgC96dCOw0AiRJSClOOmUBZQUDtOkZ2u+szy6PNG/qRPT1soEjCGWV+bbnReoKGSl10rDXAecz9EFnBmis9SlrqUb7qxQmLimXak=</DQ><InverseQ>DyeJ1VRLRDq64I/2QxGTA3y+PRVxJ8HxxFoyXgnpJZz8jqzKnCQ15M451kW8G7V5Lu9p8vebH6JW7loaDQq34sPXSI2F7MLhXlPjKdpfETNJxHQxrYXg7J3RWHoaI6kKE2iKXeBkE4VIMq/h9ILCZD9D55rvXCSdEtxAU9Lw5Fo=</InverseQ><D>AJbdCkm6xlJyDDTjG9hlmqsPvfkxiUaz5cqhDmMUfpDWzFIhM66KM+rFkmLd/Gy0WQ5sKeaeX4SJV6auVFe6nDDCAQlwJS1oXmOVIS6Q9V2yt+P7Eu2D/nSHaK5rFI1fkZ+LMgSC+/BZljdfoAcB94EfAV8/zHteAyaS/AX2c0TKaLmWZFnS1Wp5E1jYd9APSVE9lSykQr/9NGGt7YXcVoXu85SH8VMTpKwIYXjfyftjH85hSv5ydF/i5k9zYgUq9kW0gZkdKLpVyPd37zN+/RydAEbBJ6ryVhsU6B3mMb2FAKKnBh9ALIQy2ex/2u8ppmFTfyMEkG4cWzn/LQKOyME=</D></RSAKeyValue>',
    'signature' => 'Bq5aPDFkkLxiA7SUJbCS0R9BbsD8yzgf3aZ86fAtDSkVXDH+bzQ/MpvS4GIRsiO/lnXCAP/+O9Ibb4JYSAD+sQkbrJ03NhJPsE62vEK9/kR18+kpui2RQV9nG5UYqp8Vi1Z5EsKLs97i+y+DvJhSsUjRgwS/vulC6lXB8NOnwnZq0I72Xoh/55nYzIFmATEG/eE2uweMbSJXKE8fQJiAm252egJeHSpZnoP5w45bl6yVUJXZ4VzvcBkkm3YQd9zAwsx8jJH3BBfcHQbxJCa1aB6p1f062HorC3ZVVkn7C1WK+kHAqzuWqlGYGMv+OyLtPruLapfZE13VLvBe6Rr9yA=='
];
