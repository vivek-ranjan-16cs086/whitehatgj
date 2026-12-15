@extends('gopinath-alankar.layout')
@section('title', 'Gold Purchase Plans | Gopinath Alankar')

@section('content')
<main class="scheme-page">
    <div class="scheme-shell">
        @include('store.plan-comparison', ['homepage' => false])

        <section class="scheme-section" aria-labelledby="process-heading">
            <h2 id="process-heading">How enrolment works</h2>
            <ol class="scheme-step-grid">
                <li><strong>Choose a plan</strong><p>Review the duration, monthly contribution and plan terms.</p></li>
                <li><strong>Review your selection</strong><p>Access your dashboard to review payment options and request enrolment.</p></li>
                <li><strong>Track instalments</strong><p>Once the store activates your plan, see your schedule in your account.</p></li>
            </ol>
        </section>
    </div>
</main>
@endsection
