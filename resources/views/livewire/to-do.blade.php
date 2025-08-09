

<div>
    <input type ="text" wire:model="todo" wire:keydown.enter="addTodo" placeholder="add a new task" class="border p-2 mb-4" class="bg-black text-bg-black">
    <button wire:click ="addTodo" class="bg-black text-bg-black">add Todo</button>\
    <button wire:click ="resetTodos" class="bg-black text-bg-black"> Reset </button>
    <ul>
        @foreach ($todos as $todo )
                <li>
                    {{$todo}};
                </li>
        @endforeach

</div>

