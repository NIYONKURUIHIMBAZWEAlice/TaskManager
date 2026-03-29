
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Tasks
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <p class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</p>
            @endif

            <div class="flex justify-between items-center mb-6">
                <a href="/tasks/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">+ New Task</a>
                @if($completedTasks->count() > 0)
                    <form action="/tasks/clear-completed" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                            Clear Completed ({{ $completedTasks->count() }})
                        </button>
                    </form>
                @endif
            </div>

            {{-- Pending Tasks --}}
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    Pending Tasks
                    <span class="bg-yellow-100 text-yellow-700 text-sm px-2 py-1 rounded-full ml-2">{{ $pendingTasks->count() }}</span>
                </h3>

                @forelse($pendingTasks as $task)
                    <div class="border border-gray-200 rounded-lg p-4 mb-3 flex justify-between items-start">
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ $task->title }}</h4>
                            @if($task->description)
                                <p class="text-gray-500 text-sm mt-1">{{ $task->description }}</p>
                            @endif
                            @if($task->due_date)
                                <p class="text-red-400 text-sm mt-1">Due: {{ $task->due_date }}</p>
                            @endif
                        </div>
                        <div class="flex gap-2 ml-4">
                            <form action="/tasks/{{ $task->id }}/toggle" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-sm">
                                    Complete
                                </button>
                            </form>
                            <a href="/tasks/{{ $task->id }}/edit" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm">Edit</a>
                            <form action="/tasks/{{ $task->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400">No pending tasks. Create one!</p>
                @endforelse
            </div>

            {{-- Completed Tasks --}}
            @if($completedTasks->count() > 0)
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    Completed Tasks
                    <span class="bg-green-100 text-green-700 text-sm px-2 py-1 rounded-full ml-2">{{ $completedTasks->count() }}</span>
                </h3>

                @foreach($completedTasks as $task)
                    <div class="border border-gray-200 rounded-lg p-4 mb-3 flex justify-between items-start opacity-60">
                        <div>
                            <h4 class="font-semibold text-gray-800 line-through">{{ $task->title }}</h4>
                            @if($task->description)
                                <p class="text-gray-500 text-sm mt-1">{{ $task->description }}</p>
                            @endif
                        </div>
                        <div class="flex gap-2 ml-4">
                            <form action="/tasks/{{ $task->id }}/toggle" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">
                                    Undo
                                </button>
                            </form>
                            <form action="/tasks/{{ $task->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

        </div>
    </div>
</x-app-layout>