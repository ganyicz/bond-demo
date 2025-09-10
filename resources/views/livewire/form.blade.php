<?php

use Livewire\Volt\Component;

new class extends Component {
    public int $step = 1;
    public int $amount = 0;

    public function updated()
    {
        sleep(1);
    }
}; ?>

<div>
    <x-counter wire:model.live="step" />
    <x-counter wire:model.live="amount" x-step="$wire.step" />

    <div>Server: {{ $amount }}</div>
    <div wire:loading>Loading</div>
</div>
