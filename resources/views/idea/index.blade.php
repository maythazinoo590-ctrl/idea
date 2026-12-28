<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="text-muted-foreground text-sm mt-2">
                Capture your thoughts. Make a plan.
            </p>

            <x-card x-data @click="$dispatch('open-modal','create-idea')" is="button" data-test="create-idea-button"
                class="mt-10 cursor-pointer h-32 w-full text-left">
                <p>What's the idea?</p>
            </x-card>
        </header>

        <div>
            <a href="/ideas" class="btn {{ request()->has('status') ? 'btn-outlined' : '' }}">All</a>
            @foreach (App\Enums\IdeaStatus::cases() as $status)
                <a href="/ideas?status={{ $status->value }}"
                    class="btn {{ request('status') === $status->value ? '' : 'btn-outlined' }}">{{ $status->label() }}
                    <span>{{ $statusCounts->get($status->value) }}</span></a>
            @endforeach


        </div>
        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($ideas as $idea)
                    <x-card href="{{ route('idea.show', $idea) }}">

                        @if ($idea->image_path)
                        <div class="mb-4 mt-4 mx-4 rounded-t-lg overflow-hidden">
                            <img src="{{ Storage::url($idea->image_path) }}" alt="{{ $idea->title }}"
                                class="w-full h-48 object-cover rounded-lg">
                        </div>
                        @endif
                        <h3 class="text-foreground text-lg"> {{ $idea->title }}</h3>
                        <x-idea.status-label :status="$idea->status->value">
                            {{ $idea->status->label() }}
                        </x-idea.status-label>
                        <div class="mt-5 line-clamp-3">{{ $idea->description }}</div>
                        <div class="mt-4">{{ $idea->created_at->diffForHumans() }}</div>

                    </x-card>
                @empty
                    <p>No ideas at this time</p>
                @endforelse
            </div>
        </div>
        <x-modal name="create-idea" title="New Idea">
            <form x-data="{
            
                status: 'pending',
                newLink: '',
                links: [],
                steps: [],
                newStep: '',
                addStep() {
                    const description = this.newStep.trim();
            
                    if (description) {
                        this.steps.push(description);
                        this.newStep = '';
                    }
                },
            
            }" action="{{ route('idea.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="space-y-6">
                    <x-form.field label="Title" name="title" placeholder="Enter an idea title" autofocus required />

                    <div class="space-y-2">
                        <label for="Status" class="status">Status</label>
                        <div class="flex gap-x-3">
                            @foreach (App\Enums\IdeaStatus::cases() as $status)
                                <button type="button" @click="status = @js($status->value)"
                                    class="btn flex-1 h-10" data-test="button-status-{{ $status->value }}"
                                    :class="{ 'btn-outlined': status !== @js($status->value) }">
                                    {{ $status->label() }}
                                </button>
                            @endforeach

                            <input type="hidden" name="status" :value="status" class="input">
                        </div>
                        <x-form.error name="status" />
                    </div>
                    <x-form.field label="Description" name="description" type="textarea"
                        placeholder="Describe your idea" class="w-full h-32 resize-y" />
                    <div class="space-y-2">
                        <label for="image" class="label">Featured Image</label>

                        <input type="file" name="image" id="image" accept="image/*"
                            class="file:btn file:bg-primary file:text-primary-foreground file:border-0 file:rounded-lg file:px-4 file:py-2">

                        <x-form.error name="image" />
                    </div>
                    {{-- For Step --}}

                    <div>
                        <fieldset>
                            <legend class="label mb-3">Actionable Steps</legend>
                            <template x-for="(step, index) in steps" :key="index">
                                <div class="flex gap-x-2 items-center">
                                    <input name="steps[]" :value="step" class="input" readonly>
                                    <button type="button" aria-label="Remove step" @click="steps.splice(index,1)"
                                        class="form-muted-icon">
                                        <x-icons.close />
                                    </button>
                                </div>
                            </template>
                            <div class="flex gap-x-2 items-center">
                                <input type="text" x-model="newStep" data-test="new-step" id="new-step"
                                    placeholder="What need to be done? " class="input flex-1 mt-3" spellcheck="false"
                                    @keydown.enter.prevent="addStep">
                                <button type="button" data-test="submit-new-step-button" class="mt-3 form-muted-icon"
                                    @click="addStep" :disabled="newStep.trim().length === 0"
                                    aria-label="Add a new step">
                                    <x-icons.plus />
                                </button>
                            </div>

                            {{-- <pre x-text="JSON.stringify(links)">
                            </pre> --}}
                        </fieldset>
                    </div>

                    <div>
                        <fieldset>
                            <legend class="label mb-3">Links</legend>
                            <template x-for="(link, index) in links" :key="link">
                                <div class="flex gap-x-2 items-center">
                                    <input name="links[]" x-model="link" class="input">

                                    <button type="button" aria-label="Remove link" @click="links.splice(index,1)"
                                        class="form-muted-icon">
                                        <x-icons.close />
                                    </button>
                                </div>
                            </template>
                            <div class="flex gap-x-2 items-center">
                                <input type="url" x-model="newLink" data-test="new-link" name="links[]"
                                    id="new-link" placeholder="http://example.com" autocomplete="url"
                                    class="input flex-1 mt-3" spellcheck="false">
                                <button type="button" data-test="submit-new-link-button" class="mt-3"
                                    @click="links.push(newLink.trim()); newLink='';"
                                    :disabled="newLink.trim().length === 0" aria-label="Add a new link"
                                    class="form-muted-icon">
                                    <x-icons.plus />
                                </button>
                            </div>

                            {{-- <pre x-text="JSON.stringify(links)">
                            </pre> --}}
                        </fieldset>
                    </div>
                    <div class="flex justify-end gap-x-5">
                        <button type="button" @click="$dispatch('close-modal')">Cancel </button>
                        <button type="submit" class="btn">Create</button>
                    </div>


                </div>
                {{-- <button type="submit" class="btn mt-6">Create Idea</button> --}}
            </form>
        </x-modal>

    </div>
</x-layout>
