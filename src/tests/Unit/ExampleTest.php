<?php
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function test_that_true_is_truesd(): void
    {
        $this->assertTrue(true);
    }
}




test('that true is truee', function () {
    expect(true)->toBeTrue();
});

test('two numbers addition', function () {
    $result = 5 + 3;

    expect($result)->toBe(8);
});






