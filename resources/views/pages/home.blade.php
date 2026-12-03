@extends('layouts.app')
@section('title', 'Sablefield')
@section('meta_description', 'Sablefield\'s Salon Report is the salon and wellness record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Colombo · Salon and wellness</p>
<h1>Salon Report</h1>
<p>Sablefield\'s Salon Report is the salon and wellness record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Sablefield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Sablefield keeps</h2>
<p class="lede">These six books are the operating record for Salon Report. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Report</h3><p>Service, Stylist, Retail added, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Report</h3><p>Account, Contact, Opened, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sablefield</h3><p>Payer, Due, Paid, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Role title, Hourly rate, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Report</h3><p>Item, Last cost, Lead days, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sablefield</h3><p>Location, What happened, Witness, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Sablefield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@salon-report.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@salon-report.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
