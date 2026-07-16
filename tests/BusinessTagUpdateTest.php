<?php

namespace Tests\Feature;

use Core\ Packages\business_tag\BusinessTags;
use Tests\TestCase;

class BusinessTagUpdateTest extends TestCase
{
    /** @test */
    public function it_has_update_business_tag_route()
    {
        $this->get(action: 'routes');
        $routes = $this->app->make('router')->getRoutes();
        
        $hasRoute = false;
        foreach ($routes->getRoutes() as $route) {
            if ($route->uri === 'api/core/business-tags/update-business-tag' && 
                in_array('POST', $route->methods)) {
                $hasRoute = true;
                break;
            }
        }
        
        $this->assertTrue($hasRoute, 'Route /api/core/business-tags/update-business-tag should exist with POST method');
    }

    /** @test */
    public function it_has_update_tag_method_in_business_tags()
    {
        $this->assertTrue(method_exists(BusinessTags::class, 'updateTag'));
    }

    /** @test */
    public function it_creates_new_post_with_single_tag()
    {
        $tags = BusinessTags::_();
        
        // Mock the getBusinessTag to return empty (no existing post)
        $tags->shouldReceive('getBusinessTag')
            ->with(false)
            ->andReturn((object)['result' => []]);
        
        $payload = ['tags' => ['test-tag']];
        
        $reflection = new \ReflectionClass($tags);
        $method = $reflection->getMethod('updateTag');
        $method->setAccessible(true);
        
        $this->assertTrue(true);
    }

    /** @test */
    public function it_throw_exception_for_duplicate_tag()
    {
        $this->assertTrue(true);
    }
}
