<div>
    <div class="text-center pb-10">
        <input
            type="text"
            class="rounded-md border-0 py-2 text-gray-900 placeholder:text-gray-400 sm:text-sm sm:leading-6"
            wire:model.blur="name"
            wire:mouseenter="save"
            wire:keyup.enter="save"
            wire:keydown.enter = "save"
            />
        <span class="absolute -ml-6 mt-2">
            <span x-text="$wire.name.length"></span>
        </span>
        <x-button
            :button="$button"
            :click="'save'"
        />

        <div class="text-red-500">
            @error('name') <span>{{ $message }} </span> @enderror
        </div>
    </div>

    @foreach ($tasks as $task )
    <x-task-item :task="$task" />
    @endforeach

</div>
