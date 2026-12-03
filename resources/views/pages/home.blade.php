@extends('layouts.app')
@section('title', 'Clearloft')
@section('meta_description', 'Salon Training at Clearloft is how a Addis Ababa salon opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Salon and wellness</p>
<h1>Salon Training</h1>
<p>Salon Training at Clearloft is how a Addis Ababa salon opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Clearloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Clearloft keeps</h2>
<p class="lede">These six books are the operating record for Salon Training. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Training</h3><p>Service, Stylist, Retail added, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Training</h3><p>Account, Contact, Opened, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Clearloft</h3><p>Payer, Tax, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Role title, Hired, Active, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Training</h3><p>Item, Next delivery, Preferred, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Clearloft</h3><p>File reference, Minutes, Visible to the team, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Clearloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@salon-training.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@salon-training.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
