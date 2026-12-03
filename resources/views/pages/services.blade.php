@extends('layouts.app')
@section('title', 'Salon Report')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Sablefield\'s Salon Report is the salon and wellness record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Report</h3><p>Service, Stylist, Retail added, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Report</h3><p>Account, Contact, Opened, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sablefield</h3><p>Payer, Due, Paid, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Role title, Hourly rate, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Report</h3><p>Item, Last cost, Lead days, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sablefield</h3><p>Location, What happened, Witness, Minutes</p></div></a></div>
</div></section>
@endsection
