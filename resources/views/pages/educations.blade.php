@extends('layouts.content')
@section('title', 'Education | Kendra Abellana')
@section('meta_description', 'Kendra Abellana’s academic background, qualifications, and honors.')

@section('content')
@php
    $educationHistory = $educations->sortByDesc('start_year')->values();
@endphp

<section class="education-page container" aria-labelledby="education-title">
    <header class="education-heading">
        <p class="page-eyebrow">EDUCATION</p>
        <h1 id="education-title">Academic <span>background</span></h1>
        <p>My educational journey and qualifications</p>
    </header>

    @if ($educationHistory->isNotEmpty())
        <ol class="education-timeline" aria-label="Education history">
            @foreach ($educationHistory as $education)
                <li class="education-entry">
                    <div class="education-entry__date">
                        <time datetime="{{ $education->start_year }}">{{ $education->start_year }}</time>
                        <span class="education-entry__dash" aria-hidden="true">—</span>
                        @if ($education->end_year)
                            <time datetime="{{ $education->end_year }}">{{ $education->end_year }}</time>
                        @else
                            <span>Present</span>
                        @endif
                    </div>

                    <span class="education-entry__marker" aria-hidden="true"></span>

                    <article class="education-entry__record">
                        <h2>
                            {{ $education->degree }}{{ $education->field_of_study ? ' in ' . $education->field_of_study : '' }}
                        </h2>

                        <p class="education-entry__institution">
                            <i class="fas fa-building-columns" aria-hidden="true"></i>
                            <span>{{ $education->institution }}</span>
                        </p>

                        @if ($education->grade)
                            <p class="education-entry__recognition">
                                <span class="education-entry__recognition-label">Recognition</span>
                                <span>{{ $education->grade }}</span>
                            </p>
                        @endif

                        @if ($education->description)
                            <p class="education-entry__description">{{ $education->description }}</p>
                        @endif
                    </article>
                </li>
            @endforeach
        </ol>
    @else
        <div class="education-empty">
            <h2>No education records</h2>
            <p>Educational history will appear here when records are available.</p>
        </div>
    @endif
</section>
@endsection
