<?php

use App\Models\Idea;
use App\Models\User;

test('it belongs to a user', function () {
    $idea = Idea::factory()->create();
    
    expect($idea->user)->toBeInstanceOf(User::class);
});

test('it has steps', function () {
    $idea = Idea::factory()->create();

    expect($idea->steps)->toBeEmpty();

    $idea->steps()->create([
        'description' => 'This is a test',
    ]);

    expect($idea->fresh()->steps)->toHaveCount(1);
});
