<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});


// use Illuminate\Support\Facades\DB;

// test('check testing environment', function () {
//     expect(app()->environment())->toBe('testing');

//     expect(DB::connection()->getDatabaseName())
//         ->toBe('blog_laureats_test');
// });
