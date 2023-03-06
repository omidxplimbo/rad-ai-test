<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
//fieldCode[0]:4825:02-0006062:2
//fieldValue[0]:311840
//fieldCode[1]:one3
//fieldValue[1][]:cc2
//fieldCode[2]:one4
//fieldValue[2][]:bb1
//fieldCode[3]:one5
//fieldValue[3][]:vgvg
//fieldCode[5]:myTime
//fieldValue[5]:12:00:00

        $response = $this->withHeaders([
            'Access-Token' => '0be610219c7841ee8864d943318ebd4b',
            'Client-Id' => '17959574q2f0347718971594ccd86f3f4',
        ])->post('/api/core/contents', [
            'enable' => 1,
            'canComment' => 1,
            'canLike' => 1,
            'canRate' => 1,
            'name' => 'bvbvb',
            'keyword' => ['test'],
            'tags' => ['hay'],
        ]);

       dd($response);        //        $response->assertStatus(201);
    }
}
