<?php

namespace AlwaysOpen\Sidekick\Tests\Helpers;

use AlwaysOpen\Sidekick\Helpers\Email;
use AlwaysOpen\Sidekick\Tests\TestCase;

class EmailTest extends TestCase
{
    public function test_with_dots(): void
    {
        $this->assertEquals('testemail@domain.com', Email::normalizeFullEmail('te.st.email@domain.com'));
    }

    public function test_with_dashes(): void
    {
        $this->assertEquals('testemail@domain.com', Email::normalizeFullEmail('test-email@domain.com'));
    }

    public function test_with_sub_domain(): void
    {
        $this->assertEquals('testemail@domain.com', Email::normalizeFullEmail('test.email@sub.domain.com'));
    }

    public function test_with_capitals(): void
    {
        $this->assertEquals('testemail@domain.com', Email::normalizeFullEmail('TeStEmail@DomAin.cOm'));
    }

    public function test_with_everything(): void
    {
        $this->assertEquals('testemail@domain.com', Email::normalizeFullEmail('TeS.-tE-mail@multi.sub.sub.DomAin.cOm'));
    }

    public function test_invalid_address(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Email::normalizeFullEmail('TeS.-tE-mail@not.1');
    }

    public function test_aliased_domain(): void
    {
        $normalizedEmailOne = Email::normalizeFullEmail('TeS.tEmail@me.COM');
        $normalizedEmailTwo = Email::normalizeFullEmail('Te-StEm.ail@icloud.COM');
        $normalizedEmailThree = Email::normalizeFullEmail('TeS.tEma-il@mAc.com');

        $this->assertEquals($normalizedEmailOne, $normalizedEmailTwo);
        $this->assertEquals($normalizedEmailTwo, $normalizedEmailThree);
    }
}
