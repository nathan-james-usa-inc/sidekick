<?php

namespace AlwaysOpen\Sidekick\Tests\Helpers;

use AlwaysOpen\Sidekick\Helpers\Query;
use AlwaysOpen\Sidekick\Tests\TestCase;
use Illuminate\Support\Facades\DB;

class QueryTest extends TestCase
{
    public function test_simple_query(): void
    {
        $query = DB::table('fake');

        $sqlString = Query::toString($query);
        $this->assertIsString($sqlString);
        $this->assertNotEmpty($sqlString);
        $this->assertStringContainsString('fake', $sqlString);
    }

    public function test_complex_query(): void
    {
        $query = DB::table('fake')
            ->join('another', 'another.key', '=', 'fake.key')
            ->join('sub', function ($builder) {
                $builder->where('sub.id', '>', 9)
                    ->on('sub.key', '=', 'fake.key');
            });

        $sqlString = Query::toString($query);
        $this->assertIsString($sqlString);
        $this->assertNotEmpty($sqlString);
        $this->assertStringContainsString('fake', $sqlString);
        $this->assertStringContainsString('`sub`.`id` > 9', $sqlString);
        $this->assertStringContainsString('`sub`.`key` = `fake`.`key`', $sqlString);
        $this->assertStringContainsString('`another`.`key`', $sqlString);
    }
}
