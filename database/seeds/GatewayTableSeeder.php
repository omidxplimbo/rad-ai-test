<?php

use Illuminate\Database\Seeder;
use Cms\Packages\gateway\Gateway;

class GatewayTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $gateways = [
            ['id' => 1, 'name' => 'کنارگذر قزوین (رفت)', 'serial' => 110, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 2, 'name' => 'کنارگذر قزوین (برگشت)', 'serial' => 890, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 3, 'name' => 'قزوین (سلطان آباد) - زنجان (رفت)', 'serial' => 111, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 4, 'name' => 'زنجان - قزوین (سلطان آباد) (برگشت)', 'serial' => 889, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 5, 'name' => 'تاکستان - زنجان (رفت)', 'serial' => 112, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 6, 'name' => 'زنجان - تاکستان (برگشت)', 'serial' => 888, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 7, 'name' => 'قزوین - ابهر و خرم دره (رفت)', 'serial' => 113, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 8, 'name' => 'ابهر و خرم دره -قزوین (برگشت)', 'serial' => 887, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 9, 'name' => 'ابهر و خرم دره - زنجان (رفت)', 'serial' => 115, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 10, 'name' => 'زنجان - ابهر و خرم دره (برگشت)', 'serial' => 885, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 11, 'name' => 'تاکستان - ابهر و خرم دره (رفت)', 'serial' => 117, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 12, 'name' => 'ابهر و خرم دره - تاکستان (برگشت)', 'serial' => 883, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 13, 'name' => 'قزوین - تاکستان (رفت)', 'serial' => 119, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 14, 'name' => 'تاکستان - قزوین (برگشت)', 'serial' => 881, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 15, 'name' => 'تهران - رباط کریم (رفت)', 'serial' => 120, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 16, 'name' => 'رباط کریم - تهران (برگشت)', 'serial' => 880, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 17, 'name' => 'رباط کریم - ساوه (رفت)', 'serial' => 121, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 18, 'name' => 'ساوه - رباط کریم (برگشت)', 'serial' => 879, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 19, 'name' => 'قزوین - رودبار (رفت)', 'serial' => 130, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 20, 'name' => 'رودبار - قزوین (برگشت)', 'serial' => 870, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 21, 'name' => 'رستم آباد - رشت (رفت)', 'serial' => 131, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 22, 'name' => 'رشت - رستم آباد (برگشت)', 'serial' => 869, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 23, 'name' => 'تهران -قم (رفت)', 'serial' => 160, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 24, 'name' => 'قم - تهران (برگشت)', 'serial' => 840, 'latitude' => '0.0', 'longitude' => '0.0'],

            ['id' => 25, 'name' => 'کرج - قزوین (رفت)', 'serial' => 170, 'latitude' => '0.0', 'longitude' => '0.0'],
            ['id' => 26, 'name' => 'قزوین - کرج (برگشت)', 'serial' => 830, 'latitude' => '0.0', 'longitude' => '0.0'],
        ];

        foreach ($gateways as $gateway) {
            Gateway::create($gateway);
        }
    }
}
