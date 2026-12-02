@extends('layouts.app')

@section('title', 'Pewticket')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Pewticket</h1>
        <p>Pewticket holds a seat for a church night, the price asked, and whether the ticket was scanned when the door opened.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Tickets</a></div>
        <ul><li><strong>Event</strong> — recorded on each tickets row.</li><li><strong>Holder</strong> — recorded on each tickets row.</li><li><strong>Night</strong> — recorded on each tickets row.</li><li><strong>Price</strong> — recorded on each tickets row.</li><li><strong>Scanned</strong> — recorded on each tickets row.</li><li><strong>Seat</strong> — recorded on each tickets row.</li><li><strong>Door note</strong> — recorded on each tickets row.</li></ul>
    </div>
</section>
@endsection
