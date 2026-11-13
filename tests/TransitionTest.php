<?php

namespace Tests;

use Konsulting\StateMachine\Exceptions\NoModelAvailableForMethod;
use Konsulting\StateMachine\Exceptions\TransitionNotNamed;
use Konsulting\StateMachine\Transition;

class TransitionTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\Test]
    public function itMustHaveAName()
    {
        $this->expectException(TransitionNotNamed::class);

        new Transition($this->getStateMachine(), '');
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function itCanBeBuiltFluently()
    {
        $transition = Transition::fluent($this->getStateMachine(), 'open')
            ->from('closed')
            ->to('open')
            ->calls(function () {
                return "Opening";
            });

        $description = $transition->describe();
        $this->assertSame('open', $description['name']);
        $this->assertSame('closed', $description['from']);
        $this->assertSame('open', $description['to']);

        $this->assertEquals('Opening', $transition->describe()['calls']());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function itCanBeBuiltDeclaratively()
    {
        $transition = Transition::declare($this->getStateMachine(), [
            'name' => 'open',
            'from' => 'closed',
            'to' => 'open',
            'calls' => function () {
                return "Opening";
            }
        ]);

        $description = $transition->describe();
        $this->assertSame('open', $description['name']);
        $this->assertSame('closed', $description['from']);
        $this->assertSame('open', $description['to']);

        $this->assertEquals('Opening', $transition->describe()['calls']());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function itWontBuildACallableFromAStringWhenAModelIsAbsent()
    {
        $this->expectException(NoModelAvailableForMethod::class);

        Transition::fluent($this->getStateMachine(), 'open')
            ->from('closed')
            ->to('open')
            ->calls('open-door');
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function itWillBuildACallableFromAStringWhenAModelIsPresent()
    {
        $transition = Transition::fluent($this->getStateMachine()->setModel(new Helpers\TestModel), 'open')
            ->from('closed')
            ->to('open')
            ->calls('open-door');

        $this->assertEquals('Opening Door', $transition->describe()['calls']());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function itWillBuildACallableFromTheTransitionNameAModelIsPresent()
    {
        $transition = Transition::fluent($this->getStateMachine()->setModel(new Helpers\TestModel), 'open')
            ->from('closed')
            ->to('open');

        $this->assertEquals('Opening', $transition->describe()['calls']());
    }
}
