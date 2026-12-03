
@extends('layouts.app')

@section('title', $company->company_name . ' | JobTrack')
@section('page-heading', 'Company Details')

@section('content')

    {{-- Page navigation --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('companies.index') }}"
               class="text-sm text-gray-400 hover:text-violet-400 transition">
                ← Back to Companies
            </a>

            <h2 class="text-2xl font-semibold mt-4">
                {{ $company->company_name }}
            </h2>

            <p class="text-gray-400 mt-1">
                View company information and associated applications.
            </p>
        </div>

        <a href="{{ route('companies.edit', $company->id) }}"
           class="inline-flex justify-center px-5 py-3 rounded-xl
                  bg-violet-600 hover:bg-violet-700 text-white font-medium transition">
            Edit Company
        </a>
    </div>

    {{-- Company Information --}}
    <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 sm:p-8 mb-8">

        <h3 class="text-lg font-semibold mb-6">Company Information</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-400 mb-2">Company Name</p>
                <p class="font-medium">{{ $company->company_name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-400 mb-2">Company Website</p>

                @if ($company->company_website)
                    <a href="{{ $company->company_website }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="text-violet-400 hover:text-violet-300 break-all">
                        {{ $company->company_website }}
                    </a>
                @else
                    <p class="text-gray-500">Not specified</p>
                @endif
            </div>

            <div>
                <p class="text-sm text-gray-400 mb-2">Company Email</p>
                <p>{{ $company->company_email ?? 'Not specified' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-400 mb-2">Date Added</p>
                <p>{{ $company->created_at->format('M d, Y') }}</p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm text-gray-400 mb-2">Description</p>
                <p class="text-gray-300 whitespace-pre-line">
                    {{ $company->company_description ?? 'No description provided.' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Associated Job Applications --}}
    <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl overflow-hidden">

        <div class="p-6 border-b border-white/5">
            <h3 class="text-lg font-semibold">Job Applications</h3>
            <p class="text-sm text-gray-400 mt-1">
                Applications associated with this company.
            </p>
        </div>

        @forelse ($company->jobApplications as $application)

            <div class="p-6 border-b border-white/5 last:border-b-0
                        flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <h4 class="font-medium text-white">
                        {{ $application->job_title }}
                    </h4>

                    <p class="text-sm text-gray-400 mt-1">
                        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                    </p>
                </div>

                <a href="{{ route('applications.show', $application->id) }}"
                   class="text-sm font-medium text-violet-400 hover:text-violet-300">
                    View Application →
                </a>

            </div>

        @empty

            <div class="px-6 py-12 text-center">
                <h4 class="font-medium">No applications yet</h4>
                <p class="text-sm text-gray-400 mt-2">
                    You haven't added any job applications for this company.
                </p>

                <a href="{{ route('applications.create') }}"
                   class="inline-block mt-4 text-violet-400 hover:text-violet-300 font-medium">
                    Add an Application →
                </a>
            </div>

        @endforelse

    </div>

@endsection
