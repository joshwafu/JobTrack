
@extends('layouts.app')

@section('title', 'Dashboard | JobTrack')

@section('page-heading', 'Dashboard')

@section('content')

    <div class="mb-8">
        <h2 class="text-2xl font-semibold">
            Welcome back, {{ auth()->user()->name }}!
        </h2>

        <p class="text-gray-400 mt-2">
            Here's an overview of your job application journey.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6">
            <p class="text-gray-400 text-sm">Total Applications</p>
            <h3 class="text-4xl font-semibold mt-3">--</h3>
        </div>

        <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6">
            <p class="text-gray-400 text-sm">Interviews</p>
            <h3 class="text-4xl font-semibold mt-3">--</h3>
        </div>

        <div class="bg-[#1C1C1C] border border-white/5 rounded-2xl p-6">
            <p class="text-gray-400 text-sm">Offers Received</p>
            <h3 class="text-4xl font-semibold mt-3">--</h3>
        </div>

        <div class="bg-violet-600 rounded-2xl p-6">
            <p class="text-violet-100 text-sm">Upcoming Follow-ups</p>
            <h3 class="text-4xl font-semibold mt-3">--</h3>
        </div>

    </div>

@endsection
