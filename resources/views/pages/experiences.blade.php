@extends('layouts.content')
@section('title', 'Experience — Kendra Abellana')
@section('meta_description', 'Professional and leadership experience from Kendra Lynne R. Abellana.')

@section('content')
@php($experienceHistory = $experiences->sortByDesc(fn ($experience) => (int) ($experience->year ?: 0))->values())
<div class="portfolio-frame experience-page">
    <header class="page-heading">
        <h1>Experience</h1>
        <p>Roles and experiences that have shaped how I collaborate, coordinate, and deliver.</p>
    </header>

    @if ($experienceHistory->isNotEmpty())
        <ol class="experience-list" aria-label="Experience history">
            @foreach ($experienceHistory as $experience)
                <li class="experience-item{{ $loop->first ? ' is-featured' : '' }}">
                    <time class="experience-item__year" @if ($experience->year) datetime="{{ $experience->year }}" @endif>{{ $experience->year ?: '—' }}</time>
                    <article class="experience-item__body">
                        <h2>{{ $experience->role }}</h2>
                        <p class="experience-item__organization">{{ $experience->organization }}</p>
                        @if ($experience->description)<p class="experience-item__description">{{ $experience->description }}</p>@endif
                    </article>
                </li>
            @endforeach
        </ol>
    @else
        <div class="empty-page"><h2>No experience records yet</h2><p>Professional and leadership experience will appear here soon.</p></div>
    @endif
</div>
@endsection
