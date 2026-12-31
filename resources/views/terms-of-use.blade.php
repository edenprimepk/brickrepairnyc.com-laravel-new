@extends('components.master-layout')

@section('meta-tags')
    <title>Terms of use</title>
    <meta name="description"
        content="Review the terms and conditions for using our website. Understand your rights, responsibilities, and our limitations as a service provider.">
@endsection

@push('head')
    @include('components.prose-styles')
@endpush

@section('content')

    @include('components.page-hero', [
        'eyebrow' => 'Legal',
        'title' => 'Terms of Use',
        'subtitle' =>
            'These terms govern your use of the Falcon Brickworks NYC website. By browsing the site you agree to them in full.',
        'image' => 'img-content-04.jpg',
        'crumbs' => ['Terms of Use' => null],
    ])

    <section class="section">
        <div class="container max-w-3xl">
            <div data-reveal class="prose prose-lg">

                <h2>1. Acceptance of Terms</h2>
                <p>By accessing and using the <a href="/">Falcon Brickworks NYC</a> website, you agree to be bound by these
                    Terms and Conditions, all applicable laws, and local regulations. If you do not agree with any part of
                    these terms, you are prohibited from using this site. All materials on this site are protected by
                    applicable copyright and trademark laws.</p>

                <h2>2. Limited Use License</h2>
                <p>Falcon Brickworks NYC grants you a temporary, non-transferable license to download one copy of the
                    materials (information or software) on our website for personal, non-commercial, and transitory viewing
                    only. This license does not constitute a transfer of title. Under this license, you may not:</p>
                <ul>
                    <li>Modify or copy the materials;</li>
                    <li>Use the materials for any commercial purpose or public display (commercial or non-commercial);</li>
                    <li>Attempt to decompile or reverse engineer any software contained on the Falcon Brickworks NYC
                        website;</li>
                    <li>Remove any copyright or proprietary notations;</li>
                    <li>Transfer the materials to another person or host the materials on any other server.</li>
                </ul>
                <p>This license will automatically terminate if you violate any of these restrictions and may be terminated
                    by Falcon Brickworks NYC at any time. Upon termination, you must delete any downloaded materials in your
                    possession, whether electronic or printed.</p>

                <h2>3. Disclaimer</h2>
                <p>The materials on Falcon Brickworks NYC’s website are provided “as is.” We make no warranties, expressed
                    or implied, and disclaim all other warranties including, without limitation, implied warranties of
                    merchantability, fitness for a particular purpose, or non-infringement. We do not warrant or make
                    representations concerning the accuracy or reliability of the use of materials on our site or any
                    third-party sites linked to it.</p>

                <h2>4. Limitations of Liability</h2>
                <p>In no event shall Falcon Brickworks NYC or its suppliers be liable for any damages (including, but not
                    limited to, loss of data, profit, or business interruption) arising out of the use or inability to use
                    the materials on our website, even if Falcon Brickworks NYC or an authorized representative has been
                    notified of such potential damages. Note that some jurisdictions do not allow limitations on implied
                    warranties or liability for incidental or consequential damages, so these limitations may not apply to
                    you.</p>

                <h2>5. Revisions and Accuracy</h2>
                <p>The materials appearing on the Falcon Brickworks NYC website may include typographical, technical, or
                    photographic errors. We do not guarantee that any materials on our site are accurate, complete, or
                    current. Falcon Brickworks NYC may make changes to the content at any time without notice but does not
                    commit to updating the materials.</p>

                <h2>6. External Links</h2>
                <p>Falcon Brickworks NYC is not responsible for the content of any linked third-party websites. Inclusion
                    of any external link does not imply endorsement. Accessing any such site is done at your own risk.</p>

                <h2>7. Changes to Terms</h2>
                <p>Falcon Brickworks NYC may revise these Terms and Conditions at any time without notice. By continuing to
                    use this website, you agree to be bound by the most current version of these Terms.</p>

                <h2>8. Governing Law</h2>
                <p>Any legal claims related to Falcon Brickworks NYC’s website shall be governed by the laws of the State of
                    New York, without regard to conflict of law principles.</p>
            </div>
        </div>
    </section>

    @include('components.cta-band')
@endsection
