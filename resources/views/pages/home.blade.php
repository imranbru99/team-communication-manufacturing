@extends('layouts.app')
@section('title', 'Vividhouse')
@section('meta_description', 'Dublin is where Vividhouse put Team Communication Manufacturing. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Manufacturing</p>
<h1>Team Communication Manufacturing</h1>
<p>Dublin is where Vividhouse put Team Communication Manufacturing. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividhouse keeps</h2>
<p class="lede">These six books are the operating record for Team Communication Manufacturing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Team Communication Manufacturing</h3><p>Work order, Batch, Good quantity, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Team Communication Manufacturing</h3><p>Account, Contact, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividhouse</h3><p>Payer, Issued, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Role title, Hourly rate, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Team Communication Manufacturing</h3><p>Item, Pack quantity, Last cost, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividhouse</h3><p>Owner, Closed, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@team-communication-manufacturing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@team-communication-manufacturing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
