<?php

use Illuminate\Database\Seeder;
use Cms\Packages\pod_business\PodBusiness;

class PodBusinessTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $podBusinesses = array(
            0 => array('business_id' => '3276', 'sso_id' => '136248', 'user_id' => '833539', 'api_token' => '8088fdf464af4973859f1813811b7352', 'type' => 'provider', 'client_id' => '0', 'name' => 'کیپاد', 'serial' => '', 'client_secret' => '0'),
            1 => array('business_id' => '3283', 'sso_id' => '136258', 'user_id' => '833568', 'api_token' => 'a64855fbec32437b923d1943d1d2b6bb', 'type' => 'provider', 'client_id' => '0', 'name' => 'اتولیار', 'serial' => '', 'client_secret' => '0'),
            2 => array('business_id' => '3284', 'sso_id' => '136262', 'user_id' => '833594', 'api_token' => '9b3117f95f97452d8131198a010045d7', 'type' => 'provider', 'client_id' => '0', 'name' => 'تاپ', 'serial' => '', 'client_secret' => '0'),
            3 => array('business_id' => '3264', 'sso_id' => '136077', 'user_id' => '832458', 'api_token' => 'eaef4a4f86364a64a6fa58be0215414e', 'type' => 'tsp', 'client_id' => '0', 'name' => 'پارس فراگام', 'serial' => '10', 'client_secret' => '0'),
            4 => array('business_id' => '3265', 'sso_id' => '136083', 'user_id' => '832488', 'api_token' => 'ea6a8cee7c3946839afc764ad1333de3', 'type' => 'tsp', 'client_id' => '0', 'name' => 'فناپ زیرساخت', 'serial' => '20', 'client_secret' => '0'),
            5 => array('business_id' => '3266', 'sso_id' => '136087', 'user_id' => '832503', 'api_token' => '430bc19082ac4dd1a7e324264db1e256', 'type' => 'tsp', 'client_id' => '0', 'name' => 'ناک', 'serial' => '30', 'client_secret' => '0'),
            6 => array('business_id' => '3267', 'sso_id' => '136089', 'user_id' => '832517', 'api_token' => '986da5d138c6480eb15b964c8146618c', 'type' => 'tsp', 'client_id' => '0', 'name' => 'کیپک', 'serial' => '40', 'client_secret' => '0'),
            7 => array('business_id' => '833300', 'sso_id' => '136209', 'user_id' => '3273', 'api_token' => '118e0d7b09444779868a0f734c090345', 'type' => 'freeway', 'client_id' => '0', 'name' => 'آزادراه تهران-قم حوزه استحفاظی استان تهران', 'serial' => '', 'client_secret' => '0'),
            8 => array('business_id' => '833329', 'sso_id' => '136214', 'user_id' => '3274', 'api_token' => '83957edb31b64ab081887ab46364762f', 'type' => 'freeway', 'client_id' => '0', 'name' => 'آزادراه تهران-قم حوزه استحفاظی استان قم', 'serial' => '', 'client_secret' => '0'),
            9 => array('business_id' => '833351', 'sso_id' => '136218', 'user_id' => '3275', 'api_token' => 'dc6df47d7c234c128cc8a8b73b0244e0', 'type' => 'freeway', 'client_id' => '0', 'name' => 'آزادراه تهران-ساوه حوزه استحفاظی استان تهران', 'serial' => '', 'client_secret' => '0'),
            10 => array('business_id' => '833908', 'sso_id' => '136321', 'user_id' => '3293', 'api_token' => 'a4270d2df35b4e95bfb90218ab2c26b7', 'type' => 'freeway', 'client_id' => '0', 'name' => 'آزادراه تهران-ساوه حوزه استحفاظی استان مرکزی', 'serial' => '', 'client_secret' => '0'),
            11 => array('business_id' => '833929', 'sso_id' => '136329', 'user_id' => '3296', 'api_token' => '26e1d34b127241b1a108dc50447f82e7', 'type' => 'freeway', 'client_id' => '0', 'name' => 'آزادراه قزوین-زنجان حوزه استحفاظی استان قزوین', 'serial' => '', 'client_secret' => '0'),
            12 => array('business_id' => '833958', 'sso_id' => '136335', 'user_id' => '3298', 'api_token' => '142503b513b044a38d941f16f7e1dd5a', 'type' => 'freeway', 'client_id' => '0', 'name' => 'آزادراه قزوین-زنجان حوزه استحفاظی استان زنجان', 'serial' => '', 'client_secret' => '0'),
            13 => array('business_id' => '834009', 'sso_id' => '136344', 'user_id' => '3299', 'api_token' => 'dfeb66d9a62e41d186490f9fe33b6a0c', 'type' => 'freeway', 'client_id' => '0', 'name' => 'آزادراه کرج-قزوین', 'serial' => '', 'client_secret' => '0'),
            14 => array('business_id' => '834031', 'sso_id' => '136349', 'user_id' => '3302', 'api_token' => '3056692072dd48298de5107d6402712a', 'type' => 'freeway', 'client_id' => '0', 'name' => 'آزادراه کرج-قزوین', 'serial' => '', 'client_secret' => '0'),
            15 => array('business_id' => '833652', 'sso_id' => '136276', 'user_id' => '3285', 'api_token' => '8dc6939150b548bebcdd5ce7061e7f34', 'type' => 'issuer', 'client_id' => '0', 'name' => 'شرکت توسعه سامانه‌های نرم‌افزاری نگین (توسن)', 'serial' => '', 'client_secret' => '0'),
            16 => array('business_id' => '833668', 'sso_id' => '136278', 'user_id' => '3286', 'api_token' => 'c2d9c4fdce4140bbaa1c3526c19b3073', 'type' => 'issuer', 'client_id' => '0', 'name' => 'بانک مسکن', 'serial' => '', 'client_secret' => '0'),
            17 => array('business_id' => '833701', 'sso_id' => '136285', 'user_id' => '3287', 'api_token' => '8e70bb65b60844df9c9d3294af5dc0bf', 'type' => 'issuer', 'client_id' => '0', 'name' => 'شرکت آتی‌شهر هوشمند ایرانیان', 'serial' => '', 'client_secret' => '0'),
            18 => array('business_id' => '833733', 'sso_id' => '136295', 'user_id' => '3288', 'api_token' => '733c27324f2c4caeb130349154334129', 'type' => 'issuer', 'client_id' => '0', 'name' => 'تجارت الکترونیک پاسارگاد', 'serial' => '', 'client_secret' => '0'),
        );

        foreach ($podBusinesses as $podBusiness) {
            PodBusiness::create($podBusiness);
        }
    }
}
