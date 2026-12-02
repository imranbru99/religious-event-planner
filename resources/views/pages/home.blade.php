@extends('layouts.app')

@section('title', 'Holydates')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Multi-faith</p>
        <h1>Holydates</h1>
        <p>Holydates schedules a public observance, names the tradition hosting it, the hall, and whether guests from other traditions are invited.</p>
        <p>The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition\'s own calendar beside the Gregorian date.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Events</a></div>
        <ul><li><strong>Event</strong> — recorded on each events row.</li><li><strong>Host tradition</strong> — recorded on each events row.</li><li><strong>When</strong> — recorded on each events row.</li><li><strong>Hall</strong> — recorded on each events row.</li><li><strong>Other traditions invited</strong> — recorded on each events row.</li><li><strong>Expected</strong> — recorded on each events row.</li><li><strong>Plan</strong> — recorded on each events row.</li></ul>
    </div>
</section>
@endsection
