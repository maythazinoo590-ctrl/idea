<?php

namespace App\Http\Controllers;

use App\Actions\CreateIdea;
use App\Enums\IdeaStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIdeaRequest;
use App\Http\Requests\UpdateIdeaRequest;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;


class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $user = Auth::user();
        $status = $request->status;
        if (!in_array($status, IdeaStatus::values())) {
            $status = null;
        }
        $ideas = Auth::user()
            ->ideas()
            ->when(
                in_array($request->status, IdeaStatus::values()),
                fn($query) => $query->where('status', $request->status)
            )
            ->latest()
            ->get();

        return view('idea.index', [
            'ideas' => $ideas,
            'statusCounts' => Idea::StatusCounts(Auth::user()),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIdeaRequest $request, CreateIdea $action)
    {

        $action->handle($request->safe()->all());
        // $idea = Auth::user()->ideas()->create(
        //     $request->safe()->except(['steps', 'image'])
        // );

        // $idea->steps()->createMany(
        //     collect($request->safe()['steps'] ?? [])
        //         ->map(fn($step) => ['description' => $step])
        //         ->all()
        // );

        // if ($request->hasFile('image')) {
        //     $imagePath = $request->file('image')->store('ideas', 'public');

        //     $idea->update([
        //         'image_path' => $imagePath
        //     ]);
        // }

        // dd($idea->fresh()->toArray());

        return to_route('idea.index')->with('success', 'Idea Created');
    }


    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {

        Gate::authorize('workWith', $idea);
        return view('idea.show', [
            'idea' => $idea,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        Gate::authorize('workWith', $idea);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIdeaRequest $request, Idea $idea)
    {
        Gate::authorize('workWith', $idea);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {

        //Gate::authorize('delete', $idea);
        $idea->delete();
        return to_route('idea.index');
    }
}
