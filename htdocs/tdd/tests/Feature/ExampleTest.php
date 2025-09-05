<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Test;

class ExampleTest extends TestCase
{
    #[Test]
    public function hello_world_route_should_return_status_success() : void{

    /*$response = $this->get('/');

    $response->assertStatus(200);*/
    $response = $this->get('api/hello world');

    $response->assertJson(['msg' => 'Hello, World!']);

}
}
