<?php

namespace Tests\Helpers;

class Door
{
    protected $stateMachine;

    public function __construct(public $state)
    {
        $this->stateMachine = new AttachedStateMachine($this);
    }

    public function open()
    {
        $this->stateMachine->transition('open', function () {
            // echo "I am opening";
        });
    }

    public function close()
    {
        $this->stateMachine->transition('close', function () {
            // echo "I am closing";
        });
    }
}
