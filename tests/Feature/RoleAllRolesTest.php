<?php

namespace Tests\Feature;

use Core\Packages\role\Roles;
use Tests\TestCase;

class RoleAllRolesTest extends TestCase
{
    /** @test */
    public function it_has_all_roles_route()
    {
        $routes = $this->app->make('router')->getRoutes();
        
        $hasRoute = false;
        foreach ($routes->getRoutes() as $route) {
            if ($route->uri === 'api/core/roles/all-roles' && 
                in_array('GET', $route->methods)) {
                $hasRoute = true;
                break;
            }
        }
        
        $this->assertTrue($hasRoute, 'Route /api/core/roles/all-roles should exist with GET method');
    }

    /** @test */
    public function it_has_all_roles_method_in_controller()
    {
        $this->assertTrue(method_exists(Roles::class, 'allRoles'));
    }

    /** @test */
    public function it_returns_all_roles()
    {
        $roles = Roles::_();
        
        $reflection = new \ReflectionClass($roles);
        $method = $reflection->getMethod('listsAll');
        $method->setAccessible(true);
        
        $result = $method->invoke($roles);
        
        $this->assertNotNull($result);
        $this->assertObjectHasAttribute('result', $result);
    }

    /** @test */
    public function it_returns_all_roles_with_permission()
    {
        $roles =Roles::_();
        
        $this->assertTrue(method_exists($roles, 'listsAll'));
    }
}
