@extends('layouts.app')
@section('title', 'Summitworks')
@section('meta_description', 'Invoice Retail at Summitworks is how a Dublin shop opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Retail</p>
<h1>Invoice Retail</h1>
<p>Invoice Retail at Summitworks is how a Dublin shop opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Summitworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Summitworks keeps</h2>
<p class="lede">These six books are the operating record for Invoice Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Invoice Retail</h3><p>Invoice number, Bill to, Issued, Tax</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Invoice Retail</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summitworks</h3><p>Money record, Issued, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Person, Shift, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Invoice Retail</h3><p>Supplier, Supplier SKU, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summitworks</h3><p>Entry, Time, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Summitworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@invoice-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@invoice-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
