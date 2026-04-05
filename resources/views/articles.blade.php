@extends('layout')

@section('title', 'Ideas — Jeremy Nikolic')

@section('content')
<div class="py-24">
    <h1 class="font-serif text-5xl font-medium tracking-tight mb-16">Ideas</h1>

    <div class="space-y-12 max-w-2xl">
        <article class="group cursor-pointer">
            <h2 class="text-xl font-semibold mb-2 group-hover:text-gray-600 transition-colors">Why I stopped using feature flags</h2>
            <p class="text-gray-500 leading-relaxed">Feature flags feel like technical debt you defer, not avoid. Every flag is a branching decision the next developer has to trace. I thought I was being agile. I was just hiding complexity. Here's when I draw the line now — and it's earlier than I used to.</p>
        </article>

        <div class="border-t border-gray-100"></div>

        <article class="group cursor-pointer">
            <h2 class="text-xl font-semibold mb-2 group-hover:text-gray-600 transition-colors">The case for boring technology</h2>
            <p class="text-gray-500 leading-relaxed">Every year there's a new framework, a new paradigm, a new way to build the same thing you built last year. I've started treating novelty as a cost, not a benefit. The stack I trust is the one I can debug at 2am without Googling. That's worth more than anything else.</p>
        </article>

        <div class="border-t border-gray-100"></div>

        <article class="group cursor-pointer">
            <h2 class="text-xl font-semibold mb-2 group-hover:text-gray-600 transition-colors">What I learned shipping my first idea</h2>
            <p class="text-gray-500 leading-relaxed">I built it alone. No co-founder, no funding, no excuse. Launched to basically nobody. But I learned more about product, timing, and my own excuses in three months than in three years of client work. The idea wasn't the lesson. Shipping was.</p>
        </article>
    </div>
</div>
@endsection
