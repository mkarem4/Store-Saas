<?php

it('documents the customer API and its bearer authentication for local developers', function (): void {
    $this->app->instance('env', 'local');

    $this->get('/docs/api')->assertOk();

    $document = $this->getJson('/docs/api.json')->assertOk()->json();

    expect($document['servers'][0]['url'])->toEndWith('/api/v1')
        ->and($document['paths']['/auth/login']['post']['security'])->toBe([])
        ->and($document['paths']['/orders']['post']['responses'])->toHaveKey(401)
        ->and(array_column($document['components']['securitySchemes'], 'scheme'))->toContain('bearer');
});

it('restricts the API documentation outside the local environment', function (): void {
    $this->get('/docs/api')->assertForbidden();
    $this->getJson('/docs/api.json')->assertForbidden();
});
