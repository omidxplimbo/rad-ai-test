<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "18256534dc24a47dcb70b5c35db7faddf";
$config = [
  'business_id' => '11353',
  'tree' => [
        'root' => '1521',
	'rootName' => 'دسته بندی پیش فرض',

        'business' => '69821',
        'product' => '-',
        'service' => '69825',
        'entertainment' => '69829',
        'collection' => '69832',
        'competition' => '-',
        'movie' => '69828'
  ],
  "ticketTemplate" =>  2759271,

  "elasticIndex" => "bank_qc_index",
  "elasticNode" => "bank_qc_node",

  "core" => "https://core.pod.ir/",
  "service" => "https://api.pod.ir/srv/core/",

  "homat" => "http://85.133.232.226:12540/homat-api-prod/",

  "podspace" => "http://sandbox.podspace.ir:8080/api/",
  "podspaceFile" => "https://sandbox.podspace.ir/file/",

  "notification" => "",

  
  "sso" => "https://accounts.pod.ir/oauth2/",
  "sso_service" => "https://accounts.pod.ir/",
  "client_id" => $client_id,
  "client_secret" => "7f88b4c5",
  "api_token" => "eb7cb5bb5fee4e188bbc464b2ecc3904",
  "full_access_users" => [
      90628 ,
      10418330,
      128315,
      520,
      1711,
      746352,
      1960,
      2191, // saeedrnjbr
      17188 , //omid
      147, /// haeri
      2051, // javad
      90939,
      1861,
      3227033,
      18070, //amirian
      14742793,
      18013,
      6965967
  ],
	
  'privateKey' => "<RSAKeyValue><Modulus>AIl485EZef90Y/woIwogaUF+eDYC5cglYOEXa4MtNrBv7Qg6IgZCJF0cT57GalmXdWCsGsVIMHz1RlNEyboNZ5FwumtKfLCZvtvJGVZzwGNtdDkWTSUd68GkS8Xi9dxUN/59TzhKgUYA2t0XC10k+fxuEfMyw3iS9yPxruB3Hfjv</Modulus><Exponent>AQAB</Exponent><P>AM2FQ79UkVnXVtICW0XpV4JYaGfxLgWRGnDbEyBS6mxbOxg00uMNsTKGCGsL0XlcKhYXmxZ/c2kdFlmdug/HOLc=</P><Q>AKs89D2IysTa0oSS2jlNBiobWrqA75uYKM7oPbFQCC3tQVy/7arkjoJsSQtcGDXWSo7brd7lEN65yVX4CGB/WYk=</Q><DP>AJNu9Gi/G/5dMlU5h4yhljtVfKCELcWkkFlBb3kSwkS1NbFpw5dKbUGXUVaphb4P1ck/aew7xek0CqKDOcSz4AU=</DP><DQ>QJDoKveUNSupKxHQNMDlLSVJTX9mWU3DPVj2QhBCNUb7WUSJEeHCFk1MMXtVKZ+WV01fvuayOLjmwIKYbgI2uQ==</DQ><InverseQ>AIo5cSUtKUcVnG1N003rp85KB1jDA+iI8981EdTNpYHfJ5kZF3OfjLTj+xHuAV9vAvw4CfBSvRBFRhUeOICLNhI=</InverseQ><D>GAHkX0GYuZDk6SNFQz53wzVH3v7QjAxjB8wkPWtG8rcJKPel+3vPh+cqzGqQJgc6O2Cy6CL8PMZEusP3iqNOo6jFUohKu+ElTYCMLIkoFWsoHnEwnfUerh32aqNU3HZZKlc1HVXzkEDvYnryMHawGrl3vnkrPPRltSXp5wGA2nE=</D></RSAKeyValue>" ,

    'signature' => 'DBQYBKJ7ewZP8QIblrPINoTXEguD3QnQtF+HjCe1pWV+w9a1PTQu6ia/Do+3PJEw0SbYcMgvqLNctZY1K4MdusjfhU9kektY+ydWEGYK8z+ptuEI/RuuDNJOj3xu9aqijDQNuYL5afoXCCbo1NGSgIi1CsHAGVo2rmVzp9Y2tds='
];
