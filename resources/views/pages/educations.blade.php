@extends('layouts.content')
@section('title', 'Education — Kendra Abellana')
@section('meta_description', 'Academic background, qualifications, and honors of Kendra Lynne R. Abellana.')

@section('content')
@php($educationHistory = $educations->sortByDesc('start_year')->values())
<div class="portfolio-frame education-page">
    <header class="page-heading">
        <h1>Education</h1>
        <p>My academic journey and the experiences that continue to shape it.</p>
    </header>

    @if ($educationHistory->isNotEmpty())
        @php($featuredEducation = $educationHistory->first())
        <article class="education-feature">
            <div class="education-feature__date">
                <span class="section-label">CURRENT STUDY</span>
                <p><time datetime="{{ $featuredEducation->start_year }}">{{ $featuredEducation->start_year }}</time><span aria-hidden="true">—</span>@if ($featuredEducation->end_year)<time datetime="{{ $featuredEducation->end_year }}">{{ $featuredEducation->end_year }}</time>@else<span>Present</span>@endif</p>
            </div>
            <div class="education-feature__details">
                <p class="education-feature__institution">{{ $featuredEducation->institution }}</p>
                <h2>{{ $featuredEducation->degree }}{{ $featuredEducation->field_of_study ? ' in ' . $featuredEducation->field_of_study : '' }}</h2>
                @if ($featuredEducation->grade)<p class="education-honor"><i class="fas fa-star" aria-hidden="true"></i>{{ $featuredEducation->grade }}</p>@endif
                @if ($featuredEducation->description)<p class="education-feature__description">{{ $featuredEducation->description }}</p>@endif
            </div>
            <span class="education-feature__arrow" aria-hidden="true">↗</span>
        </article>

        @if ($educationHistory->count() > 1)
            <div class="education-grid">
                @foreach ($educationHistory->skip(1) as $education)
                    <article class="education-card">
                        <p class="education-card__years"><time datetime="{{ $education->start_year }}">{{ $education->start_year }}</time><span aria-hidden="true">—</span>@if ($education->end_year)<time datetime="{{ $education->end_year }}">{{ $education->end_year }}</time>@else<span>Present</span>@endif</p>
                        <p class="education-card__institution">{{ $education->institution }}</p>
                        <h2>{{ $education->degree }}{{ $education->field_of_study ? ' in ' . $education->field_of_study : '' }}</h2>
                        @if ($education->grade)<p class="education-honor"><i class="fas fa-star" aria-hidden="true"></i>{{ $education->grade }}</p>@endif
                        @if ($education->description)<p class="education-card__description">{{ $education->description }}</p>@endif
                    </article>
                @endforeach
            </div>
        @endif
    @else
        <div class="empty-page"><h2>No education records yet</h2><p>Educational history will appear here when records are available.</p></div>
    @endif
</div>
@endsection
