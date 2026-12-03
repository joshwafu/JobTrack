
@extends('layouts.app')

@section('title', 'Edit Company | JobTrack')
@section('page-heading', 'Edit Company')

@section('content')

    {{-- Page introduction --}}
    <div class="mb-8">
        <a href="{{ route('companies.index') }}"
           class="text-sm text-gray-400 hover:text-violet-400 transition">
            ← Back to Companies
        </a>

        <h2 class="text-2xl font-semibold mt-4">
            Edit Company
        </h2>

        <p class="text-gray-400 mt-2">
            Update the information for {{ $company->company_name }}.
        </p>
    </div>

    {{-- Form container --}}
    <div class="max-w-3xl bg-[#1C1C1C] border border-white/5 rounded-2xl p-6 sm:p-8">

        <form action="{{ route('companies.update', $company->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-6">

                {{-- Company Name --}}
                <div>
                    <label for="company_name"
                           class="block text-sm font-medium text-gray-300 mb-2">
                        Company Name <span class="text-red-400">*</span>
                    </label>

                    <input
                        type="text"
                        id="company_name"
                        name="company_name"
                        value="{{ old('company_name', $company->company_name) }}"
                        placeholder="e.g. Google"
                        required
                        class="w-full bg-[#111111] border border-white/10 rounded-xl px-4 py-3
                               text-white placeholder-gray-500 outline-none
                               focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition"
                    >

                    @error('company_name')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Company Website --}}
                <div>
                    <label for="company_website"
                           class="block text-sm font-medium text-gray-300 mb-2">
                        Company Website
                    </label>

                    <input
                        type="url"
                        id="company_website"
                        name="company_website"
                        value="{{ old('company_website', $company->company_website) }}"
                        placeholder="https://example.com"
                        class="w-full bg-[#111111] border border-white/10 rounded-xl px-4 py-3
                               text-white placeholder-gray-500 outline-none
                               focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition"
                    >

                    @error('company_website')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Company Email --}}
                <div>
                    <label for="company_email"
                           class="block text-sm font-medium text-gray-300 mb-2">
                        Company Email
                    </label>

                    <input
                        type="email"
                        id="company_email"
                        name="company_email"
                        value="{{ old('company_email', $company->company_email) }}"
                        placeholder="careers@example.com"
                        class="w-full bg-[#111111] border border-white/10 rounded-xl px-4 py-3
                               text-white placeholder-gray-500 outline-none
                               focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition"
                    >

                    @error('company_email')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Company Description --}}
                <div>
                    <label for="company_description"
                           class="block text-sm font-medium text-gray-300 mb-2">
                        Company Description
                    </label>

                    <textarea
                        id="company_description"
                        name="company_description"
                        rows="4"
                        placeholder="Add some information about the company..."
                        class="w-full bg-[#111111] border border-white/10 rounded-xl px-4 py-3
                               text-white placeholder-gray-500 outline-none resize-y
                               focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition"
                    >{{ old('company_description', $company->company_description) }}</textarea>

                    @error('company_description')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Form buttons --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 mt-8 pt-6 border-t border-white/10">

                <a href="{{ route('companies.index') }}"
                   class="px-5 py-3 rounded-xl text-center text-gray-300
                          hover:bg-white/5 transition">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-violet-600 hover:bg-violet-700
                           text-white font-medium transition">
                    Save Changes
                </button>

            </div>

        </form>
    </div>

@endsection
