<?php

namespace AlwaysOpen\Sidekick\Tests\Helpers;

use AlwaysOpen\Sidekick\Helpers\Strings;
use AlwaysOpen\Sidekick\SidekickFacade;
use AlwaysOpen\Sidekick\Tests\TestCase;

class StringsTest extends TestCase
{
    public function test_properly_changes_class_to_just_name(): void
    {
        $this->assertNotEquals('Strings', Strings::class);
        $this->assertEquals('Strings', Strings::nameFromClass(Strings::class));
    }

    public function test_null_class_from_name(): void
    {
        $this->assertEquals('', Strings::modelClassFromName(null));
    }

    public function test_invalid_class_from_name(): void
    {
        $this->assertEquals('Not A Class', Strings::modelClassFromName('Not A Class'));
    }

    public function test_properly_adds_spacing(): void
    {
        $expected = 'My New Sentence';
        $input = 'MyNewSentence';
        $this->assertEquals($expected, Strings::pascalToSpaces($input));
    }

    public function test_properly_prettifies_class_name(): void
    {
        $expected = 'Strings';
        $this->assertNotEquals($expected, Strings::class);
        $this->assertEquals($expected, Strings::nameFromClassPretty(Strings::class));

        $expected = 'Sidekick Facade';
        $this->assertNotEquals($expected, SidekickFacade::class);
        $this->assertEquals($expected, Strings::nameFromClassPretty(SidekickFacade::class));
    }

    public function test_properly_creates_pascal(): void
    {
        $input = 'My New Sentence';
        $expected = 'MyNewSentence';
        $this->assertEquals($expected, Strings::spacesToPascal($input));
    }

    public function test_properly_prettifies_name(): void
    {
        $input = 'Strings';
        $expected = 'Strings';
        $this->assertEquals($expected, Strings::modelClassFromNamePretty($input));
    }
}
