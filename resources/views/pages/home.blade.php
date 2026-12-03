@extends('layouts.app')
@section('title', 'Pioneerbarn')
@section('meta_description', 'In Addis Ababa, Pioneerbarn runs Garage Forecasting as the daily book of the garage, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Automotive</p>
<h1>Garage Forecasting</h1>
<p>In Addis Ababa, Pioneerbarn runs Garage Forecasting as the daily book of the garage, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneerbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneerbarn keeps</h2>
<p class="lede">These six books are the operating record for Garage Forecasting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Garage Forecasting</h3><p>Job card, Plate, Due, Window end</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Garage Forecasting</h3><p>Account, Contact, Priority, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerbarn</h3><p>Currency, Approved, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Station, Overtime ok, Crew note, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Garage Forecasting</h3><p>Supplier SKU, Last cost, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerbarn</h3><p>Location, What happened, Severity, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneerbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@garage-forecasting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@garage-forecasting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
