
@extends('layouts.app')

@section('title', 'Add Application | JobTrack')
@section('page-heading', 'Add Application')

@section('content')

    @php
        $inputClass = 'w-full bg-[#141414] border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition';
        $labelClass = 'block text-sm font-medium text-gray-300 mb-2';
    @endphp

    {{-- Page heading --}}
    <div class="mb-8">
        <h2 class="text-2xl font-semibold">Add Job Application</h2>
        <p class="text-gray-400 mt-1">
            Keep track of a new opportunity in your job search.
        </p>
    </div>

    {{-- Back button --}}
    <div class="mb-6">
        <a href="{{ route('applications.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white transition">
            <span>&larr;</span>
            Back to Applications
        </a>
    </div>

    {{-- Validation summary --}}
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400">
            <p class="font-medium mb-2">Please check the following errors:</p>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('applications.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Company Information --}}
        <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 md:p-8">

            <div class="mb-6">
                <h3 class="text-lg font-semibold">Company Information</h3>
                <p class="text-sm text-gray-400 mt-1">
                    Select a company or add a new one.
                </p>
            </div>

            {{-- Company option --}}
            <div class="mb-6">
                <label for="company_option" class="{{ $labelClass }}">
                    Company Selection
                </label>

                <select name="company_option" id="company_option"
                        class="{{ $inputClass }}" required>

                    <option value="existing"
                        {{ old('company_option', 'existing') === 'existing' ? 'selected' : '' }}>
                        Select Existing Company
                    </option>

                    <option value="new"
                        {{ old('company_option') === 'new' ? 'selected' : '' }}>
                        Add New Company
                    </option>
                </select>

                @error('company_option')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Existing company section --}}
            <div id="existing-company-section">
                <label for="company_id" class="{{ $labelClass }}">
                    Select Company
                </label>

                <select name="company_id" id="company_id" class="{{ $inputClass }}">
                    <option value="">-- Select Company --</option>

                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}"
                            {{ old('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->company_name }}
                        </option>
                    @endforeach
                </select>

                @error('company_id')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror

                @if ($companies->isEmpty())
                    <p class="text-sm text-gray-500 mt-2">
                        You haven't added any companies yet. You can add one using the option above.
                    </p>
                @endif
            </div>

            {{-- New company section --}}
            <div id="new-company-section" class="space-y-5" style="display: none;">

                <div>
                    <label for="company_name" class="{{ $labelClass }}">
                        Company Name <span class="text-red-400">*</span>
                    </label>

                    <input type="text" name="company_name" id="company_name"
                           value="{{ old('company_name') }}"
                           placeholder="Enter company name"
                           class="{{ $inputClass }}">

                    @error('company_name')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="company_website" class="{{ $labelClass }}">
                            Company Website
                        </label>

                        <input type="url" name="company_website" id="company_website"
                               value="{{ old('company_website') }}"
                               placeholder="https://example.com"
                               class="{{ $inputClass }}">

                        @error('company_website')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="company_email" class="{{ $labelClass }}">
                            Company Email
                        </label>

                        <input type="email" name="company_email" id="company_email"
                               value="{{ old('company_email') }}"
                               placeholder="careers@example.com"
                               class="{{ $inputClass }}">

                        @error('company_email')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div>
                    <label for="company_description" class="{{ $labelClass }}">
                        Company Description
                    </label>

                    <textarea name="company_description" id="company_description"
                              rows="3" placeholder="A short description about the company..."
                              class="{{ $inputClass }}">{{ old('company_description') }}</textarea>

                    @error('company_description')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Job Information --}}
        <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 md:p-8">

            <div class="mb-6">
                <h3 class="text-lg font-semibold">Job Information</h3>
                <p class="text-sm text-gray-400 mt-1">
                    Enter the details of the position you're applying for.
                </p>
            </div>

            <div class="space-y-5">

                {{-- Job title --}}
                <div>
                    <label for="job_title" class="{{ $labelClass }}">
                        Job Title <span class="text-red-400">*</span>
                    </label>

                    <input type="text" name="job_title" id="job_title"
                           value="{{ old('job_title') }}"
                           placeholder="e.g. Junior PHP Developer"
                           class="{{ $inputClass }}" required>

                    @error('job_title')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Job description --}}
                <div>
                    <label for="job_description" class="{{ $labelClass }}">
                        Job Description
                    </label>

                    <textarea name="job_description" id="job_description"
                              rows="4" placeholder="Enter job responsibilities or requirements..."
                              class="{{ $inputClass }}">{{ old('job_description') }}</textarea>

                    @error('job_description')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Employment type and work setup --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="employment_type" class="{{ $labelClass }}">
                            Employment Type
                        </label>

                        <select name="employment_type" id="employment_type"
                                class="{{ $inputClass }}">

                            @foreach ([
                                'Not Specified',
                                'Full-time',
                                'Part-time',
                                'Contract',
                                'Internship',
                                'Freelance',
                                'Temporary'
                            ] as $type)
                                <option value="{{ $type }}"
                                    {{ old('employment_type', 'Not Specified') === $type ? 'selected' : '' }}>
                                    {{ $type === 'Not Specified' ? '-- Not Specified --' : $type }}
                                </option>
                            @endforeach

                        </select>

                        @error('employment_type')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="work_setup" class="{{ $labelClass }}">
                            Work Setup
                        </label>

                        <select name="work_setup" id="work_setup"
                                class="{{ $inputClass }}">

                            @foreach ([
                                'Not Specified',
                                'On-site',
                                'Hybrid',
                                'Remote'
                            ] as $setup)
                                <option value="{{ $setup }}"
                                    {{ old('work_setup', 'Not Specified') === $setup ? 'selected' : '' }}>
                                    {{ $setup === 'Not Specified' ? '-- Not Specified --' : $setup }}
                                </option>
                            @endforeach

                        </select>

                        @error('work_setup')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Salary range --}}
                <div>
                    <label class="{{ $labelClass }}">Salary Range</label>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <input type="number" name="salary_min" id="salary_min"
                                   min="0" step="0.01"
                                   value="{{ old('salary_min') }}"
                                   placeholder="Minimum salary"
                                   class="{{ $inputClass }}">

                            @error('salary_min')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <input type="number" name="salary_max" id="salary_max"
                                   min="0" step="0.01"
                                   value="{{ old('salary_max') }}"
                                   placeholder="Maximum salary"
                                   class="{{ $inputClass }}">

                            @error('salary_max')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Job URL --}}
                <div>
                    <label for="job_url" class="{{ $labelClass }}">
                        Job Posting URL
                    </label>

                    <input type="url" name="job_url" id="job_url"
                           value="{{ old('job_url') }}"
                           placeholder="https://example.com/job-posting"
                           class="{{ $inputClass }}">

                    @error('job_url')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Application Status and Dates --}}
        <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 md:p-8">

            <div class="mb-6">
                <h3 class="text-lg font-semibold">Application Tracking</h3>
                <p class="text-sm text-gray-400 mt-1">
                    Set the current status and important dates.
                </p>
            </div>

            <div class="space-y-5">

                {{-- Status --}}
                <div>
                    <label for="status" class="{{ $labelClass }}">
                        Application Status <span class="text-red-400">*</span>
                    </label>

                    <select name="status" id="status" class="{{ $inputClass }}" required>

                        @foreach ([
                            'Saved',
                            'Applied',
                            'Interviewing',
                            'Assessment',
                            'Waiting for Feedback',
                            'Offered',
                            'Hired',
                            'Rejected',
                            'Withdrawn'
                        ] as $status)
                            <option value="{{ $status }}"
                                {{ old('status', 'Saved') === $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach

                    </select>

                    @error('status')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Dates --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="applied_at" class="{{ $labelClass }}">
                            Date Applied
                        </label>

                        <input type="date" name="applied_at" id="applied_at"
                               value="{{ old('applied_at') }}"
                               class="{{ $inputClass }}">

                        @error('applied_at')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="next_follow_up_at" class="{{ $labelClass }}">
                            Next Follow-up Date
                        </label>

                        <input type="date" name="next_follow_up_at" id="next_follow_up_at"
                               value="{{ old('next_follow_up_at') }}"
                               class="{{ $inputClass }}">

                        @error('next_follow_up_at')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

            </div>
        </div>

        {{-- Form actions --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

            <a href="{{ route('applications.index') }}"
               class="px-6 py-3 rounded-xl border border-white/10 text-gray-300
                      hover:bg-white/5 text-center transition">
                Cancel
            </a>

            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-violet-600 hover:bg-violet-700
                           text-white font-medium transition">
                Save Application
            </button>

        </div>

    </form>

    {{-- Company selection toggle --}}
    <script>
        const companyOption = document.getElementById('company_option');
        const existingSection = document.getElementById('existing-company-section');
        const newSection = document.getElementById('new-company-section');

        function toggleCompanyFields() {
            const isNew = companyOption.value === 'new';

            existingSection.style.display = isNew ? 'none' : 'block';
            newSection.style.display = isNew ? 'block' : 'none';
        }

        companyOption.addEventListener('change', toggleCompanyFields);

        // Set the correct section when the page first loads.
        toggleCompanyFields();
    </script>

@endsection
