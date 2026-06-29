<x-app-layout>

    <x-slot name="header">

        Edit Task

    </x-slot>


    <div class="py-8 bg-slate-900 min-h-screen">

        <div class="max-w-4xl mx-auto">


            <div class="bg-white p-8 rounded-2xl">


                <form
                    method="POST"
                    action="/tasks/{{ $task->id }}">

                    @csrf
                    @method('PUT')


                    <!-- Title -->
                    <input
                        name="title"
                        value="{{ $task->title }}"
                        class="border p-3 w-full mb-4">


                    <!-- Description -->
                    <textarea
                        name="description"
                        class="border p-3 w-full mb-4">{{ $task->description }}</textarea>


                    <!-- Progress -->
                    <label>

                        Progress %

                    </label>


                    <input
                        type="number"
                        min="0"
                        max="100"
                        name="progress"
                        value="{{ $task->progress ?? 0 }}"
                        class="border p-3 w-full mb-4">


                    <!-- Status -->
                    <select
                        name="status"
                        class="border p-3 w-full mb-4">


                        <option
                            {{ $task->status=='Pending' ? 'selected':'' }}>

                            Pending

                        </option>


                        <option
                            {{ $task->status=='In Progress' ? 'selected':'' }}>

                            In Progress

                        </option>


                        <option
                            {{ $task->status=='Completed' ? 'selected':'' }}>

                            Completed

                        </option>

                    </select>


                    <button
                        class="bg-blue-600 text-white px-5 py-3 rounded">

                        Update Task

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>