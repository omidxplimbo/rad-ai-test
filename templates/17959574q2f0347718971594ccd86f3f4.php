<?php

/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "17959574q2f0347718971594ccd86f3f4";
$config = [
  'business_id' => '17664',
  'tree' => [
    'root' => '2888',
    'rootName' => 'دسته بندی 1',

    'business' => '5748',
    'product' => '-',
    'service' => '5752',
    'entertainment' => '5759',
    'collection' => '5762',
    'competition' => '-',
    'movie' => '5756',

    'activities' => '4126',

  ],
  "ticketTemplate" => 30941,
  "elasticIndex" => "bank_etc_index",
  "elasticNode" => "bank_etc_node",
  "service" => "http://sandbox.pod.ir/srv/basic-platform/",


#  "sso" => "https://accounts.pod.ir/oauth2/",
#  "sso_service" => "https://accounts.pod.ir/",

  "homat" => "http://85.133.232.226:12540/homat-api-test/",
  // "podspace" => "http://sandbox.podspace.ir:8080/api/",

  'podspace' => 'http://10.56.16.44:8080/api/',

  'podspaceFile' =>"http://sandbox.podspace.ir:8080/file/",

  'notification' => 'http://sandbox.pod.ir/srv/notif-sandbox/',

  "service" => "https://sandbox.pod.ir/srv/basic-platform/",

  "sso" => "https://accounts.pod.ir/oauth2/",

  "client_id" => $client_id,
  "client_secret" => "16d67069",
  "api_token" => "0be610219c7841ee8864d943318ebd4b",
  "full_access_users" => [
    90628,
    2191, // saeedrnjbr
    17188, //omid
    147, /// haeri
    2051, // javad
    90939,
    1861,
    18070, //amirian

  ],
  'privateKey' => '<RSAKeyValue><Modulus>ALdDDTLlMiPzSxRV/f0LwJ1aJvhr3Cw43gs2AhkP90y6Ag0g7Ycnb1bmS2ttnViNNejpDsrVe9YMcN3xRLtsQCLdgI87YN5eAZlQXA1blBoIFyfTKCTRELjoc+R8BcnaMrRrRwQ+E++6CcufDPPZauValL3vUU4clohjYrB0FQI9</Modulus><Exponent>AQAB</Exponent><P>AO+OSrWVhSYOK7M03uS0W3xECjHu8kGOvjuBxqVOelB9dQqTiO+c2A/7OUvaofe2C/4I7kgucoCg/JICxfQ2e6c=</P><Q>AMPXgiYFESseQ/ciTRF4neA3kcU3MwcLIboOvL9hpUBgDAl5niTfuha/8qy2p/4F0z7lsT6XbRnVoQ5D5Cfqv3s=</Q><DP>AIl2xooylahDw3HfafQlRsYlKRCEREG4TpNJIhtj0C51/36lMJQHFbj9+V/8wqqprXIF3+5NsOj8+FI1AzDjPss=</DP><DQ>ObEArAaOGi+eQe0e2ui3SVfVX011gLuswcyZmZ9AOQiSQzBKf/5QKWd+K5bbQh+hLUQoxJGDGDswaK1jRscGhQ==</DQ><InverseQ>AJqp1FRd6fmXeQWi9Gjht6rP6EzUSwqn5aRTzbqaIhG60sY1T1jIfg3kfJfLyyd5svlWPtF7i5h9JUrqTQ5f1a0=</InverseQ><D>eiVNyctrpPyG4TIDjMJlijtJWDCD2lG45V4E/fFfUht0PI3i4z9MfW4XfK3dvuS3ttqHinfKBzvZioRB3G3lPHWUylMNlH5BIXZPMG/m0aavkQN9rXSmSilxlgf4h/xCtmp/3cHX6n3BXLWZHP3tbTUbwI7LyEcgwNd0eWHr0J0=</D></RSAKeyValue>',
  'signature' => 'hXw9zStelYhccfuT5E53Fr8+5N4ll/8cFRBeF+ABDFSoLdkiD1vF41LwGtcucJXMYcwxcyssDdxrbem34AFT39VyJlYXiEkJ2EVor2N5y1a0Vhb8diiD6hTRaOe9Bi1IyoRVhOTj2z9waZliCqDH3HACLkWNPIyzXInZlkSaIN8='
];
