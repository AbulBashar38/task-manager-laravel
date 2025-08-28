<x-app-layout>
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <h1 class="text-3xl font-semibold text-gray-900">Task Manager</h1>

            <a href="{{ route('create-task') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Task
            </a>
        </div>
    </header>
    <main>
        <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            @php
            $categories = [
            ['key' => 'emergency', 'title' => 'Emargency', 'tasks' => $emergencyTasks ?? []],
            ['key' => 'important', 'title' => 'Importent', 'tasks' => $importantTasks ?? []],
            ['key' => 'not_important', 'title' => 'Not Importent', 'tasks' => $notImportantTasks ?? []],
            ];
            @endphp

            <div class="grid gap-6 grid-cols-1 md:grid-cols-3">
                @foreach($categories as $category)
                <section class="bg-white shadow sm:rounded-lg p-4">
                    <header class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-medium text-gray-900">{{ $category['title'] }}</h2>
                        <span class="text-sm text-gray-500">{{ count($category['tasks']) }} {{ Str::plural('task', count($category['tasks'])) }}</span>
                    </header>

                    @if(empty($category['tasks']))
                    <div class="text-sm text-gray-500">No tasks in this category.</div>
                    @else
                    <div class="space-y-4">
                        @foreach($category['tasks'] as $task)
                        @php
                        $status = strtolower($task->status ?? 'unknown');
                        if (in_array($status, ['done','completed','complete'])) {
                        $badgeClass = 'bg-green-100 text-green-800';
                        } elseif (in_array($status, ['in progress','in-progress','ongoing'])) {
                        $badgeClass = 'bg-yellow-100 text-yellow-800';
                        } elseif (in_array($status, ['pending','todo'])) {
                        $badgeClass = 'bg-blue-100 text-blue-800';
                        } else {
                        $badgeClass = 'bg-gray-100 text-gray-800';
                        }
                        @endphp

                        <article class="border border-gray-100 rounded-lg p-4 hover:shadow-sm">
                            <div class="flex items-start justify-between">
                                <div class="min-w-0">
                                    <h3 class="text-sm font-semibold text-gray-900 truncate">{{ $task->name ?? 'Untitled Task' }}</h3>
                                    @if(!empty($task->description))
                                    <p class="mt-1 text-sm text-gray-600 line-clamp-3">{{ $task->description }}</p>
                                    @endif
                                </div>

                                <div class="ml-4 flex-shrink-0">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                                        {{ ucfirst($task->status ?? 'unknown') }}
                                    </span>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>
                    @endif
                </section>
                @endforeach
            </div>
        </div>
    </main>
</x-app-layout>
