<?php

use function Livewire\Volt\{state};

state(['word']);

?>

<div>
    <h1> {{ strrev($word) }}</h1>
</div>
