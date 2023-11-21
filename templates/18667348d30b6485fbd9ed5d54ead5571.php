<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "18667348d30b6485fbd9ed5d54ead5571";
$config = [
  'business_id' => 21286,
  
'tree' => [
         'root' => 3470,
	'rootName' => 'دسته بندی پیش فرض',

        'business' => '6612',
        'product' => '-',
        'service' => '6616',
        'entertainment' => '6620',
        'collection' => '6621',
        'competition' => '-',
        'movie' => '6619'
  ],


  "ticketTemplate" => 34575,

  "elasticIndex" => "bank_qc_index",
  "elasticNode" => "bank_qc_node",

  'core' => 'https://sandbox.pod.ir/srv/basic-platform/',
//  'core' => 'http://sandbox.pod.ir:8080/',
  "service" => "https://sandbox.pod.ir/srv/basic-platform/",
//  "service" => "http://sandbox.pod.ir:8080/",
  "sso" => "https://accounts.pod.ir/oauth2/",

  "homat" => "http://85.133.232.226:12540/homat-api-test/",

  "podspace" => "https://sandbox.podspace.ir/api/",
  "podspaceFile" => "https://sandbox.podspace.ir/file/",
  "notification" => "http://sandbox.pod.ir/srv/notif-sandbox",
 
  "sso" => "https://accounts.pod.ir/oauth2/",
  "sso_service" => "https://accounts.pod.ir/",
  "client_id" => $client_id,
  "client_secret" => "9bf445b1ee204769",
  "api_token" => "4ce045d9860c4fabbd3bc09eadca5fd6",
  "full_access_users" => [
      90628 ,
      10418330,
      128315,
      520,
      1711,
      746352,
      6254762,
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
	
  'privateKey' => '<RSAKeyValue><Modulus>ALrz2HfKUP+/oMSsVSyfxnUwn0p6Hlw19FK6UpHBOJ47ezTRJtsGIhjJ6ZB3XC6NUv7zA0RKLn5ojjdmRcgCU2drI4uXbbtmK7K4TaPzVZq38Ueh0Pyn/VBUBAF7yfZGXuyBjkUwqXafComZLaYU7KZ9mRj/7z+e3Svk2wdD+IVT</Modulus><Exponent>AQAB</Exponent><P>APDIxWKefi5TCtSeXRDsBGxG7bLHGWYqdwakN1MtVNNIao8etL0ygB9OrbEXWq+HHdF4z8U9QfKz3VL2FsAvwS8=</P><Q>AMbEOYFg3YPSWw4LAySF0zr13MM1D3x3IVAQCFY1R47c1GUQEYFklb965tnkwlrAgYpkRfHT/+1zDYuIzGOzzR0=</Q><DP>BcO4vgivWqqQStDTx5Du9iyoiiwsFn8TxGvwCyS9sCU+r9h7WUA5QwaeL+wwNp2UgCxVRRKXXpkhxlev6b/67w==</DP><DQ>BrGO+jNn4kuQM23dgjpbfa3P7Gb6CYf9gDO6BCUxLrdzE6Ax5ribbmJWKdpRTTsUYbO0w0sPYFCykRNfRrBEZQ==</DQ><InverseQ>dwdKMyRUKeDr0KGwMWEEkzehA3bsnbrVGcvr4N8SjmH9kRgjOV/zuNgE8uRyJ/widcLwXGyfcHSOKM+jAl75YQ==</InverseQ><D>HnXYkTv/kovwb9r8TbcCqNlxOrtG8xM/abM9/M2UogNjAaoKQKlxKMTNL2KjPFp+aVfC8n97r9DtSw141Su71tg58VbS5vj4BdDRYNAxqfiwz6wykwaW+RVmx1e2yyiqVSKxqodagzUP4F2dqIx5cv4GGirnMI7ANzwIC0LG57E=</D></RSAKeyValue>',
  'signature' => 'hL4aWGoixJeL5SHagyaGHy0Rapt9c6aMwN71vgjY5dyWDrn+jLXvvDkOR81N8qoJ4QjT3i6ODr4xwzQNEWoDY+IjplfDWb0h73NrbvJszHipZA5twIHorljNsjmf44Y+OdxZMMlIvcm+teFLM56kcpOyYfsIc6XQbmH2DDVlRIE='
];