<section class="scheme-section" aria-labelledby="plans-heading">
    @if($homepage)
        <h2 id="plans-heading">Gold purchase plans</h2>
    @else
        <h1 id="plans-heading">Gold purchase plans</h1>
    @endif
    <div class="scheme-card-grid">
        @forelse($schemes as $plan)
            <article class="scheme-card">
                <p class="scheme-kicker">{{ $plan->duration_months }} months</p>
                <h3>{{ $plan->name }}</h3>
                <p>{{ $plan->summary }}</p>
                <p>{{ $plan->monthly_amount === null ? 'Choose your monthly contribution' : '₹'.number_format($plan->monthly_amount, 2).' per month' }}</p>
                <a class="scheme-button scheme-button-gold" href="{{ route('schemes.show', $plan) }}">View plan</a>
            </article>
        @empty
            <p>No plans are currently available.</p>
        @endforelse
    </div>
</section>
