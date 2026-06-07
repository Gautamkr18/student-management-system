<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                  
           

                  <div style="display:flex; gap:20px;">

    <div style="background-color:blue; color:white; padding:20px; border-radius:10px; width:250px;">
        <h2>Total Students</h2>
        <h1>{{ $totalStudents }}</h1>
    </div>

    <div style="background-color:green; color:white; padding:20px; border-radius:10px; width:250px;">
        <h2>Total Sections</h2>
        <h1>{{ $totalSections }}</h1>
    </div>

</div>

<div style="margin-top:20px;">
    <a href="{{ route('students.index') }}"
       style="background-color:#2563eb; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">
        Manage Students
    </a>
</div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
