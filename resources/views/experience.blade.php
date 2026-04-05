@extends('layout')

@section('title', 'Experience — Jeremy Nikolic')

@section('content')
<div class="py-24">
    <h1 class="font-serif text-5xl font-medium tracking-tight mb-16">Experience</h1>

    <div class="space-y-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-gray-400 font-medium">2022 — Present</div>
            <div class="md:col-span-2">
                <h2 class="text-xl font-semibold mb-2">Team Lead, Laravel</h2>
                <p class="text-gray-600 leading-relaxed">Leading a team of five engineers building the future of the Laravel ecosystem. Balancing technical architecture with people leadership. Currently navigating a promotion path toward Engineering Manager — still deciding how I feel about it.</p>
            </div>
        </div>

        <div class="border-t border-gray-100"></div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-gray-400 font-medium">2016 — 2022</div>
            <div class="md:col-span-2">
                <h2 class="text-xl font-semibold mb-2">Independent Consultant</h2>
                <p class="text-gray-600 leading-relaxed">Six years as auto-entrepreneur building web applications for clients across Europe. Learned to ship fast, communicate clearly, and when to push back on scope. Hit revenue ceilings, closed the chapter.</p>
            </div>
        </div>

        <div class="border-t border-gray-100"></div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-gray-400 font-medium">2013 — 2016</div>
            <div class="md:col-span-2">
                <h2 class="text-xl font-semibold mb-2">Junior → Mid Engineer</h2>
                <p class="text-gray-600 leading-relaxed">Paid my dues. Wrote code, made mistakes, learned the difference between clever and right. Studied two years in France, two years in Scotland. Started coding at 12, finally got paid for it around 21.</p>
            </div>
        </div>
    </div>
</div>
@endsection
