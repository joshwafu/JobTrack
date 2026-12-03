
@extends('layouts.app')

@section('title', 'Application Details | JobTrack')
@section('page-heading', 'Application Details')

@section('content')

    {{-- Page heading --}}
    <div class="mb-8">
        <h2 class="text-2xl font-semibold">Application Details</h2>
        <p class="text-gray-400 mt-1">
            View the information and progress of this job application.
        </p>
    </div>

    {{-- Success message --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400">
            {{ session('success') }}
        </div>
    @endif

    {{-- Navigation and actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <a href="{{ route('applications.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white transition">
            <span>&larr;</span>
            Back to Applications
        </a>

        <a href="{{ route('applications.edit', $application->id) }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium transition">
            Edit Application
        </a>

    </div>

    {{-- Application header --}}
    <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 md:p-8 mb-6">

        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">

            <div>
                <h3 class="text-2xl font-semibold">
                    {{ $application->job_title }}
                </h3>

                <p class="text-gray-400 mt-2">
                    {{ $application->company->company_name }}
                </p>
            </div>

            <span class="inline-flex w-fit items-center px-4 py-2 rounded-full text-sm font-medium bg-violet-500/10 text-violet-400 border border-violet-500/20">
                {{ $application->status }}
            </span>

        </div>

    </div>

    {{-- Application information --}}
    <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 md:p-8 mb-6">

        <h3 class="text-lg font-semibold mb-6">Application Information</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <div>
                <p class="text-sm text-gray-500 mb-2">Employment Type</p>
                <p class="text-gray-200">
                    {{ $application->employment_type ?? 'Not Specified' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-2">Work Setup</p>
                <p class="text-gray-200">
                    {{ $application->work_setup ?? 'Not Specified' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-2">Date Applied</p>
                <p class="text-gray-200">
                    {{ $application->applied_at?->format('M d, Y') ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-2">Next Follow-up</p>
                <p class="text-gray-200">
                    {{ $application->next_follow_up_at?->format('M d, Y') ?? 'N/A' }}
                </p>
            </div>

        </div>

    </div>

    {{-- Salary information --}}
    <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 md:p-8 mb-6">

        <h3 class="text-lg font-semibold mb-6">Salary Information</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500 mb-2">Minimum Salary</p>
                <p class="text-gray-200 text-lg font-medium">
                    {{ $application->salary_min !== null ? '₱' . number_format($application->salary_min, 2) : 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-2">Maximum Salary</p>
                <p class="text-gray-200 text-lg font-medium">
                    {{ $application->salary_max !== null ? '₱' . number_format($application->salary_max, 2) : 'N/A' }}
                </p>
            </div>

        </div>

    </div>

    {{-- Job description --}}
    <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 md:p-8 mb-6">

        <h3 class="text-lg font-semibold mb-4">Job Description</h3>

        @if ($application->job_description)
            <p class="text-gray-300 leading-relaxed whitespace-pre-line">{{ $application->job_description }}</p>
        @else
            <p class="text-gray-500 italic">No job description provided.</p>
        @endif

        <div class="mt-6 pt-6 border-t border-white/5">

            <p class="text-sm text-gray-500 mb-2">Job Posting URL</p>

            @if ($application->job_url)
                <a href="{{ $application->job_url }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="text-violet-400 hover:text-violet-300 break-all transition">
                    {{ $application->job_url }}
                </a>
            @else
                <p class="text-gray-500 italic">No job posting URL provided.</p>
            @endif

        </div>

    </div>

    {{-- Company information --}}
    <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 md:p-8 mb-6">

        <h3 class="text-lg font-semibold mb-6">Company Information</h3>

        <div class="space-y-5">

            <div>
                <p class="text-sm text-gray-500 mb-2">Company Name</p>
                <p class="text-gray-200">
                    {{ $application->company->company_name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-2">Company Website</p>

                @if ($application->company->company_website)
                    <a href="{{ $application->company->company_website }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="text-violet-400 hover:text-violet-300 break-all transition">
                        {{ $application->company->company_website }}
                    </a>
                @else
                    <p class="text-gray-500 italic">No website provided.</p>
                @endif
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-2">Company Email</p>
                <p class="text-gray-200">
                    {{ $application->company->company_email ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-2">Company Description</p>

                @if ($application->company->company_description)
                    <p class="text-gray-300 leading-relaxed whitespace-pre-line">
                        {{ $application->company->company_description }}
                    </p>
                @else
                    <p class="text-gray-500 italic">No company description provided.</p>
                @endif
            </div>

        </div>

    </div>

    {{-- Record timestamps --}}
    <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 md:p-8">

        <h3 class="text-lg font-semibold mb-6">Record Information</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500 mb-2">Created At</p>
                <p class="text-gray-300">
                    {{ $application->created_at?->format('M d, Y h:i A') ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-2">Last Updated</p>
                <p class="text-gray-300">
                    {{ $application->updated_at?->format('M d, Y h:i A') ?? 'N/A' }}
                </p>
            </div>

        </div>

    </div>

@endsection
