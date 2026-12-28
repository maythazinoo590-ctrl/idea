<?php

use App\Models\Idea;
use App\Models\User;

it('stores and displays every submitted actionable step', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('idea.store'), [
        'title' => 'Prepare the launch',
        'status' => 'pending',
        'steps' => ['Review the roadmap', 'Write the launch plan'],
    ]);

    $response->assertRedirect(route('idea.index'));

    $idea = Idea::query()->sole();

    $this->assertDatabaseCount('steps', 2);
    $this->get(route('idea.show', $idea))
        ->assertOk()
        ->assertSeeText('Review the roadmap')
        ->assertSeeText('Write the launch plan');
});
