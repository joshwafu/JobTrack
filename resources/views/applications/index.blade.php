
@extends('layouts.app')

@section('title', 'My Applications | JobTrack')
@section('page-heading', 'Applications')

@section('content')

    {{-- Page heading --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-semibold">Your Job Applications</h2>
            <p class="text-gray-400 mt-1">
                Track and manage your job application journey.
            </p>
        </div>

        <a href="{{ route('applications.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 rounded-xl
                  bg-violet-600 hover:bg-violet-700 text-white font-medium transition">
            + Add Application
        </a>
    </div>

    {{-- Success message --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400">
            {{ session('success') }}
        </div>
    @endif

    {{-- Applications table --}}
    <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl overflow-hidden">

        @if ($applications->isEmpty())

            {{-- Empty state --}}
            <div class="px-6 py-16 text-center">
                <h3 class="text-lg font-semibold">No applications yet</h3>

                <p class="text-gray-400 mt-2">
                    Start tracking your job search by adding your first application.
                </p>

                <a href="{{ route('applications.create') }}"
                   class="inline-block mt-5 text-violet-400 hover:text-violet-300 font-medium">
                    Add your first application →
                </a>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    {{-- Table header --}}
                    <thead class="bg-white/[0.03] text-gray-400 text-sm">
                        <tr>
                            <th class="px-6 py-4 font-medium">Job Position</th>
                            <th class="px-6 py-4 font-medium">Company</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium">Employment</th>
                            <th class="px-6 py-4 font-medium">Work Setup</th>
                            <th class="px-6 py-4 font-medium">Applied Date</th>
                            <th class="px-6 py-4 font-medium text-right">Actions</th>
                        </tr>
                    </thead>

                    {{-- Table body --}}
                    <tbody class="divide-y divide-white/5">

                        @foreach ($applications as $application)

                            <tr class="hover:bg-white/[0.03] transition">

                                {{-- Job title --}}
                                <td class="px-6 py-4">
                                    <a href="{{ route('applications.show', $application->id) }}"
                                       class="font-medium text-white hover:text-violet-400 transition">
                                        {{ $application->job_title }}
                                    </a>
                                </td>

                                {{-- Company --}}
                                <td class="px-6 py-4 text-gray-300">
                                    {{ $application->company->company_name }}
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full
                                                 text-xs font-medium bg-violet-500/10 text-violet-400">
                                        {{ $application->status }}
                                    </span>
                                </td>

                                {{-- Employment type --}}
                                <td class="px-6 py-4 text-gray-400">
                                    {{ $application->employment_type ?? 'N/A' }}
                                </td>

                                {{-- Work setup --}}
                                <td class="px-6 py-4 text-gray-400">
                                    {{ $application->work_setup ?? 'N/A' }}
                                </td>

                                {{-- Applied date --}}
                                <td class="px-6 py-4 text-gray-400 whitespace-nowrap">
                                    {{ $application->applied_at?->format('M d, Y') ?? 'N/A' }}
                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-3">

                                        <a href="{{ route('applications.show', $application->id) }}"
                                           class="text-violet-400 hover:text-violet-300 text-sm font-medium">
                                            View
                                        </a>

                                        <a href="{{ route('applications.edit', $application->id) }}"
                                           class="text-gray-300 hover:text-white text-sm font-medium">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('applications.destroy', $application->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this job application? This action cannot be undone.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-400 hover:text-red-300 text-sm font-medium">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

        @endif

    </div>

@endsection
