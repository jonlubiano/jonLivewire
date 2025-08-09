<div class="bg-gray-900 p-4 min-h-screen text-white">
    <input type="text" class="p-2 rounded-md- bg-gray-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500" wire:keydown.enter="addTodo" placeholder="Add a new Todo.." wire:model="todo">
    <button class="p-2 ml-2 bg-teal-600 hover:bg-teal-700 rounded-md text-white font-semibold transition" wire:click="addTodo">To DO</button>
    <ul class="mt-4 space y-2">
        @foreach($todos as $todo)
        <li class="p-2 bg-gray-800 text-teal-300 rounded-md shadow-sm">{{$todo}}</li>
        @endforeach
    {{-- The Master doesn't talk, he acts. --}}
</div>