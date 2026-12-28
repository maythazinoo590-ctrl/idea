<x-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <div class="flex justify-between items-center">
            <a href="{{ route('idea.index') }} " class="flex items-center gap-x-2 text-small font-medium">
                <x-icons.arrow-back />
                Back to Ideas
            </a>

            <div class="flex gap-x-3 items-center">
                <button class="btn btn-outlined">
                    <x-icons.external />Edit</button>
                <form method="POST" action="{{ route('idea.destroy', $idea) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outlined text-red-500">Delete</button>
                </form>
            </div>
        </div>

        @if ($idea->image_path)
            <div class="rounded-lg overflow-hidden">
                <img src="{{ asset('storage/' . $idea->image_path) }}" alt=""
                    class="w-full h-auto object-cover">
            </div>
        @endif
        <div class="mt-8 space-y-6">
            <h1 class="font-bold text-4xl">{{ $idea->title }}</h1>
            <div class="mt-2 flex gap-x-3 items-center">
                <x-idea.status-label :status="$idea->status->value">
                    {{ $idea->status->label() }}

                </x-idea.status-label>

                <div class="text-muted-foreground text-sm mt-5">{{ $idea->created_at->diffForHumans() }}</div>

            </div>
            <x-card class="mt-6">
                <div class="text-foreground max-w-none cursor-pointer">{{ $idea->description }}</div>
            </x-card>


            @if ($idea->steps->count())
                <div>
                    <h3 class="font-bold text-xl mt-6">Actionable Steps</h3>

                    <div class="mt-4 space-y-2">
                        @foreach ($idea->steps as $step)
                            <x-card is="div" class="text-primary flex font-medium gap-x-3 items-center">
                                <form method="POST" action="{{ route('step.update', $step) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex items-center gap-x-3">
                                        <button type="submit" role="checkbox"
                                            class="size-5 flex items-center justify-center rounded-lg text-primary-foreground border border-primary {{ $step->completed ? 'bg-primary' : 'border border-primary' }}">
                                            &check;
                                        </button>
                                        <span
                                            class="{{ $step->completed ? 'line-through text-muted-foreground' : '' }}">{{ $step->description }}</span>
                                    </div>
                                </form>
                            </x-card>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($idea->links->count())
                <div>
                    <h3 class="font-bold text-xl mt-6">Links</h3>

                    <div class="mt-4 space-y-2">
                        @foreach ($idea->links as $links)
                            <x-card :href="$links" class="text-primary flex font-medium gap-x-3 items-center">

                                <x-icons.external />{{ $links }}</x-card>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layout>
