<?php

test('the health endpoint returns ok status', function () {
    $response = $this->get('/health');

    $response->assertStatus(200);
    $response->assertExactJson([
        'status' => 'ok',
    ]);
});

test('the info endpoint returns application information', function () {
    $response = $this->get('/training/info');
    
    $response->assertStatus(200);
    $response->assertJsonStructure([
        'php_version',
        'laravel_version',
        'environment',
    ]);
    $response->assertJson([
        'laravel_version' => app()->version(),
    ]);
}); 

test('unknown training endpoint returns not found', function() {
    $response = $this->get('/training/missing');
    $response->assertStatus(404);
});