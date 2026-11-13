<?php

namespace Tests;

use Konsulting\StateMachine\Exceptions\TransitionFailed;

class AttachableStateMachineTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\Test]
    public function itWillBuildAStateMachineAsDefined()
    {
        $stateMachine = new Helpers\AttachedStateMachine(new Helpers\TestModel);

        $this->assertCount(2, $stateMachine->getTransitions());
        $this->assertEquals('closed', $stateMachine->getCurrentState());
        $stateMachine->transition('open');
        $this->assertEquals('open', $stateMachine->getCurrentState());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function doorCanOpen()
    {
        $door = new Helpers\Door('closed');
        $door->open();

        $this->assertEquals('open', $door->state);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function doorCannotClose()
    {
        $this->expectException(TransitionFailed::class);

        $door = new Helpers\Door('closed');
        $door->close();
    }
}
