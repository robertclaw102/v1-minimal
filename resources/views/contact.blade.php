@extends('layout')

@section('title', 'Contact — Jeremy Nikolic')

@section('content')
<div class="py-24">
    <h1 class="font-serif text-5xl font-medium tracking-tight mb-6">Contact</h1>
    <p class="text-xl text-gray-600 mb-16 max-w-xl">Not looking for unsolicited pitches. Otherwise, reach out wherever feels natural.</p>

    <div class="space-y-6 max-w-xl">
        <a href="https://twitter.com/jeremynikolic" class="flex items-center gap-4 text-lg text-gray-900 hover:text-gray-600 transition-colors group">
            <span class="text-gray-400 group-hover:text-gray-600 transition-colors">→</span>
            <span>@jeremynikolic</span>
            <span class="text-gray-400 text-sm ml-2">Twitter / X</span>
        </a>

        <a href="https://github.com/jeremynikolic" class="flex items-center gap-4 text-lg text-gray-900 hover:text-gray-600 transition-colors group">
            <span class="text-gray-400 group-hover:text-gray-600 transition-colors">→</span>
            <span>github.com/jeremynikolic</span>
            <span class="text-gray-400 text-sm ml-2">GitHub</span>
        </a>

        <a href="mailto:jeremy@nikolic.fr" class="flex items-center gap-4 text-lg text-gray-900 hover:text-gray-600 transition-colors group">
            <span class="text-gray-400 group-hover:text-gray-600 transition-colors">→</span>
            <span>jeremy@nikolic.fr</span>
            <span class="text-gray-400 text-sm ml-2">Email</span>
        </a>
    </div>
</div>
@endsection
