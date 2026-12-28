@extends('layouts.content')
@section('title', 'Contact — Kendra Abellana')
@section('meta_description', 'Get in touch with Kendra Lynne R. Abellana.')

@section('content')
<div class="portfolio-frame contact-page">
    <section class="contact-layout" aria-labelledby="contact-title">
        <div class="contact-intro">
            <h1 id="contact-title">Let’s get<br><em>in touch.</em></h1>
            <p>I’d love to hear from you. Whether you have a question about a project or just want to connect, feel free to reach out.</p>
            @php
                $location = trim(implode(', ', array_filter([$contact?->city, $contact?->country]))) ?: ($profile->location ?? '');
                $email = $contact?->email ?: ($profile->email ?? null);
                $portfolioUrl = filter_var($contact?->website_url, FILTER_VALIDATE_URL)
                    ? $contact->website_url
                    : 'https://abellana-portfolio-psi.vercel.app';
            @endphp
            @if ($location)
                <p class="contact-location"><i class="fas fa-location-dot" aria-hidden="true"></i>{{ $location }}</p>
            @endif
        </div>

        <div class="contact-card" aria-label="Contact information">
            @php
                $contactRows = [];
                if ($email) $contactRows[] = ['label' => 'Email', 'value' => $email, 'href' => 'mailto:' . $email, 'icon' => 'fa-regular fa-envelope', 'external' => false];
                if ($contact?->phone) $contactRows[] = ['label' => 'Phone', 'value' => $contact->phone, 'href' => 'tel:' . preg_replace('/[^0-9+]/', '', $contact->phone), 'icon' => 'fa-solid fa-phone', 'external' => false];
                if ($contact?->github_url) $contactRows[] = ['label' => 'GitHub', 'value' => '', 'href' => $contact->github_url, 'icon' => 'fa-brands fa-github', 'external' => true];
                if ($contact?->linkedin_url) $contactRows[] = ['label' => 'LinkedIn', 'value' => '', 'href' => $contact->linkedin_url, 'icon' => 'fa-brands fa-linkedin-in', 'external' => true];
                if ($contact?->instagram_url) $contactRows[] = ['label' => 'Instagram', 'value' => '', 'href' => $contact->instagram_url, 'icon' => 'fa-brands fa-instagram', 'external' => true];
                $contactRows[] = ['label' => 'Original portfolio', 'value' => '', 'href' => $portfolioUrl, 'icon' => 'fa-solid fa-globe', 'external' => true];
            @endphp
            @forelse ($contactRows as $row)
                <a class="contact-row" href="{{ $row['href'] }}" @if ($row['external']) target="_blank" rel="noopener noreferrer" @endif>
                    <span class="contact-row__icon"><i class="{{ $row['icon'] }}" aria-hidden="true"></i></span>
                    <span class="contact-row__text"><strong>{{ $row['label'] }}</strong>@if ($row['value'])<small>{{ $row['value'] }}</small>@endif</span>
                    <span class="contact-row__arrow" aria-hidden="true">→</span>
                </a>
            @empty
                <div class="contact-empty"><h2>Contact details coming soon</h2></div>
            @endforelse
        </div>
    </section>
</div>
@endsection
