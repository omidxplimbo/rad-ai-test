<?php

/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "18682629g64434d74b0004e8ecb3d3be1";
$config = [
    'business_id' => 21265,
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

    "notification" => "",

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
    "client_secret" => "7b2e01858be24a91",
    "api_token" => "9521539211c34e96b7a9241ca0825dfe",
    "full_access_users" => [
        90628,
        10418330,
        128315,
        520,
        1711,
        746352,
        1960,
        2191, // saeedrnjbr
        17188, //omid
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

    'privateKey' => '<RSAKeyValue><Modulus>ALvr342CXojSPAJQlfrIxtVftIXnj3VLBstwUpSxZPrqbOrhRLVDGPHLFwDTtuU2kBuTsYgKoh3ideEzfVvlaiHd40Cyt/nsubC8VF6yskupQhMX1i5OLpKa2nBEgc/R4wGoRFDwZZZ/qDBrcZT7xfgMX67f/ib5oUoa9ICbOuQT</Modulus><Exponent>AQAB</Exponent><P>AOjLNT7oImagNJeQZ5Hsx1RDjbkEO6kIL2udlfwbXf+DIx4YImIMRke4U/em8mJwfuTb0IYTA6jDa4eeoYrKK5k=</P><Q>AM6nirhSO4xG2mSCJGub4KIDaTcCFLFZaDjgfi20ixSRcT6dhtLL/pJdXlhgyf4UDkV4uW7OvcHqIsnXhQqh+Is=</Q><DP>AIow1xLYylMRlybB2jmNzWYAFAlYsfHNohjIG1jlBg+/0QD0YrTBhJbenTnOKOS20x0YP9jXQLzWBOclC9BP40E=</DP><DQ>ANXqmK40cW/D6E4iaZD6yozq+v72KHVtF3XI7NRjD5U6+P7YEbgjcmIQRJk3l+Bq4lsHnOwXFlalB13ous9G2w==</DQ><InverseQ>HnWzWSEQBCrz5xTHRFsbK37PwD2nzHOrJMq5YM42+IsJ5R9IDs5BjUAFBk8Y0EvxsEuGubhB5XbviSjD0J6U0w==</InverseQ><D>AIHafcGlAnn8/CaFVP3UW0D6Px4AYqskSu+tEANbiXGxJ84uF3JBiS0bryuNIGbHC1Fi/1wILPoFkHsrP0aPAoRwy3DJHgT33kqTNWjKcpmBhe9wuzydyVjpf+zNLX1KTyhK+6p/+SkgBlhJzRw2PEAFLro2FItA+r8afsrqFHGh</D></RSAKeyValue>',
    'signature' => 'mMtkfbmAqFuOKY+KAcqKP7cmZfJU3/JPS+zXMH5DphsGv9Vxgx1z07VcZXM4itGXh6Ys6ARicert/x2v+vAvAeFoKPqog17C8dFwqr9yJKpVem2uGOIpWUtof49p0yOp72Xph9XnPDSe485ROX6QTgXqg+VG9R1ROuBuNoB7+DY='
];
