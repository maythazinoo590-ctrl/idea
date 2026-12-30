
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
        ->fill('@new-step', 'Do a thing')
        ->click('@submit-new-step-button')
        ->fill('@new-step', 'Do another thing')
        ->click('@submit-new-step-button')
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

    expect($idea->steps)->toHaveCounts(2);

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

it('adds multiple actionable steps to the idea form', function () {
    $this->actingAs(User::factory()->create());

    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('@new-step', 'Review the roadmap')
        ->click('@submit-new-step-button')
        ->fill('@new-step', 'Write the launch plan')
        ->keys('@new-step', 'Enter')
        ->assertCount('input[name="steps[]"]', 2)
        ->assertScript(
            "Array.from(document.querySelectorAll('input[name=\"steps[]\"]')).map(input => input.value)",
            ['Review the roadmap', 'Write the launch plan'],
        )
        ->assertNoJavaScriptErrors();
});
