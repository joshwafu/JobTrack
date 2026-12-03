@extends('layouts.app')

@section('title', 'My Companies | JobTrack')
@section('page-heading', 'My Companies')

@section('content')

    {{-- Page heading and Add Company button --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-semibold">Your Companies</h2>
            <p class="text-gray-400 mt-1">
                Manage the companies you're interested in working for.
            </p>
        </div>

        <a href="{{ route('companies.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 rounded-xl
                  bg-violet-600 hover:bg-violet-700 text-white font-medium transition">
            + Add Company
        </a>
    </div>

    {{-- Success and error messages --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400">
            {{ session('error') }}
        </div>
    @endif

    {{-- Companies table --}}
    <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl overflow-hidden">

        @if ($companies->isEmpty())

            <div class="px-6 py-16 text-center">
                <h3 class="text-lg font-semibold">No companies yet</h3>
                <p class="text-gray-400 mt-2">
                    Start by adding a company you're interested in.
                </p>

                <a href="{{ route('companies.create') }}"
                   class="inline-block mt-5 text-violet-400 hover:text-violet-300 font-medium">
                    Add your first company →
                </a>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-white/[0.03] text-gray-400 text-sm">
                        <tr>
                            <th class="px-6 py-4 font-medium">Company</th>
                            <th class="px-6 py-4 font-medium">Website</th>
                            <th class="px-6 py-4 font-medium">Email</th>
                            <th class="px-6 py-4 font-medium text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/5">

                        @foreach ($companies as $company)
                            <tr class="hover:bg-white/[0.03] transition">

                                <td class="px-6 py-4">
                                    <span class="font-medium text-white">
                                        {{ $company->company_name }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-gray-400">
                                    @if ($company->company_website)
                                        <a href="{{ $company->company_website }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="text-violet-400 hover:text-violet-300">
                                            Visit Website
                                        </a>
                                    @else
                                        <span class="text-gray-500">Not specified</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-gray-400">
                                    {{ $company->company_email ?? 'Not specified' }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-3">

                                        <a href="{{ route('companies.show', $company->id) }}"
                                           class="text-violet-400 hover:text-violet-300 text-sm font-medium">
                                            View
                                        </a>

                                        <a href="{{ route('companies.edit', $company->id) }}"
                                           class="text-gray-300 hover:text-white text-sm font-medium">
                                            Edit
                                        </a>

                                        <form action="{{ route('companies.destroy', $company->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this company?')">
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