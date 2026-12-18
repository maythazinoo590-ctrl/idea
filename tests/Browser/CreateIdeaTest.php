
<?php

use App\Models\Idea;
use App\Models\User;

it('creates an idea with the selected status', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('title', 'Some Example Title')
        ->click('@button-status-completed')
        ->fill('description', 'An example description')
        ->fill('@new-step', 'Review the roadmap')
        ->click('@submit-new-step-button')
        ->fill('@new-link', 'http://laracasts.com')
        ->click('@submit-new-link-button')
        ->fill('@new-link', 'http://laravel.com')
        ->click('@submit-new-link-button')
        ->click('Create')
        ->assertPathIs('/ideas')
        ->assertSee('Some Example Title')
        ->assertNoJavaScriptErrors();

    $idea = Idea::query()->firstOrFail();

    expect($idea->toArray())->toMatchArray([
        'title' => 'Some Example Title',
        'status' => 'completed',
        'description' => 'An example description',
        'links' => ['http://laracasts.com', 'http://laravel.com'],
    ]);

    $this->assertDatabaseHas('steps', [
        'idea_id' => $idea->id,
        'description' => 'Review the roadmap',
    ]);

    visit(route('idea.show', $idea))
        ->assertSee('Actionable Steps')
        ->assertSee('Review the roadmap')
        ->click('[role="checkbox"]')
        ->assertNoJavaScriptErrors();

    $this->assertDatabaseHas('steps', [
        'idea_id' => $idea->id,
        'description' => 'Review the roadmap',
        'completed' => true,
    ]);
});

it('adds an actionable step to the idea form', function () {
    $this->actingAs(User::factory()->create());

    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('@new-step', 'Review the roadmap')
        ->click('@submit-new-step-button')
        ->assertSee('Review the roadmap')
        ->assertNoJavaScriptErrors();
});
