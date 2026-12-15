<?php

namespace AlwaysOpen\Sidekick\Tests\Helpers;

use AlwaysOpen\Sidekick\Helpers\Arrays;
use AlwaysOpen\Sidekick\Tests\TestCase;

class ArraysTest extends TestCase
{
    public function test_merge_empty_array_into_existing(): void
    {
        $expected = [123];
        $this->assertEquals(
            $expected,
            Arrays::uniqueMergeColumn(['found' => [123]], [], 'found'),
        );
    }

    public function test_merge_existing_array_into_empty(): void
    {
        $expected = [123];
        $this->assertEquals(
            $expected,
            Arrays::uniqueMergeColumn([], ['found' => [123]], 'found'),
        );
    }

    public function test_merge_two_nested_arrays(): void
    {
        $array1 = ['found' => [
            '0',
            '1',
        ]];

        $array2 = ['found' => [
            '1',
            '2',
        ]];

        $merged = Arrays::uniqueMergeColumn($array1, $array2, 'found');
        $this->assertTrue(in_array('0', $merged));
        $this->assertTrue(in_array('1', $merged));
        $this->assertTrue(in_array('2', $merged));
    }
}
