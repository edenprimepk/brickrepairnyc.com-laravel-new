@extends('components.master-layout')

@section('meta-tags')
    <title>Privacy Policy</title>
    <meta name="description"
        content="Learn how we collect, use, and protect your personal information. Your privacy is important to us. Read our full privacy policy here.">
@endsection

@php
    $sections = [
        [
            'title' => 'Purpose of Data Collection',
            'body' => 'We collect personal information strictly for the purpose of scheduling consultations, providing estimates, performing contracted services, and maintaining professional communication. All data collected is used only for relevant business operations or as required by law.',
        ],
        [
            'title' => 'Use and Disclosure',
            'body' => 'Personal information is used solely for the purposes specified at the time of collection or for closely related functions. We do not share your data with third parties unless legally obligated or with your explicit consent.',
        ],
        [
            'title' => 'Data Retention',
            'body' => 'We retain your information only for as long as it is necessary to fulfill our service commitments, manage project records, or comply with regulatory requirements.',
        ],
        [
            'title' => 'Collection Practices',
            'body' => 'All data is collected through lawful and transparent means, such as online forms, emails or direct communications, with your knowledge and, where applicable, your consent.',
        ],
        [
            'title' => 'Data Integrity',
            'body' => 'We ensure that all personal information we collect is accurate, relevant, and up-to-date to serve you efficiently and professionally.',
        ],
        [
            'title' => 'Security Measures',
            'body' => 'We implement appropriate safeguards to protect your information from unauthorized access, misuse, loss, or alteration. This includes secure data storage and controlled access protocols.',
        ],
        [
            'title' => 'Client Rights and Access',
            'body' => 'Information regarding our data handling practices is available upon request. We are committed to full transparency and accountability in managing your personal data.',
        ],
    ];
@endphp

@section('content')

    @include('components.page-hero', [
        'eyebrow' => 'Legal',
        'title' => 'Privacy Policy',
        'subtitle' =>
            'At <a href="/" class="font-medium text-gold-700 underline underline-offset-2">Falcon Brickworks NYC</a>, a trusted brick repair and masonry contractor serving New York City, we value the privacy and security of our clients\' personal information. This policy outlines how we collect, use, and safeguard your data in the course of providing our services.',
        'image' => false,
        'crumbs' => ['Privacy Policy' => null],
    ])

    <section class="section">
        <div class="container max-w-3xl">
            <ol class="border-t border-paper-300">
                @foreach ($sections as $index => $section)
                    <li data-reveal class="flex items-start gap-6 border-b border-paper-300 py-8">
                        <span class="numeral w-10 shrink-0 text-3xl">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h2 class="text-xl font-semibold sm:text-2xl lg:text-2xl">{{ $section['title'] }}</h2>
                            <p class="mt-3 text-base leading-relaxed text-coal-600">{{ $section['body'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <p data-reveal class="mt-10 rounded-2xl bg-paper-100 p-7 font-display text-lg font-semibold leading-relaxed text-coal-900">
                As a licensed and experienced contractor in NYC, we operate with the highest standards of integrity,
                professionalism, and respect for your privacy.
            </p>
        </div>
    </section>

    @include('components.cta-band')
@endsection
