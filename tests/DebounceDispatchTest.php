<?php

namespace AlwaysOpen\Sidekick\Tests;

use AlwaysOpen\Sidekick\Jobs\DebouncedJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Bus;

class DebounceDispatchTest extends TestCase
{
    public function test_wait_time_uses_whole_milliseconds(): void
    {
        config(['cache.default' => 'array']);
        Bus::fake([DebouncedJob::class]);

        $start = Carbon::parse('2024-12-02 00:00:00.000000');
        $this->travelTo($start);
        DebouncedJob::dispatchAndDebounce(new class implements ShouldQueue {
        }, 10, 20);

        $this->travelTo($start->copy()->addMicroseconds(11500));

        $job = Bus::dispatched(DebouncedJob::class)->sole();
        self::assertSame(1, $job->getWaitTime());
    }
}
