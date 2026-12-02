@extends('layouts.app')
@section('title', 'Invoice Retail')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Invoice Retail at Summitworks is how a Dublin shop opens the day: who is booked, what is owed, and what is running low.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Invoice Retail</h3><p>Invoice number, Bill to, Issued, Tax</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Invoice Retail</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summitworks</h3><p>Money record, Issued, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Person, Shift, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Invoice Retail</h3><p>Supplier, Supplier SKU, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summitworks</h3><p>Entry, Time, Severity, Witness</p></div></a></div>
</div></section>
@endsection
