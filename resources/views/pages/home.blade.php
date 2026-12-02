@extends('layouts.app')
@section('title', 'Quietdesk')
@section('meta_description', 'Quietdesk keeps Food Safety Checklist on one screen so a restaurant team in Warsaw can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Restaurant</p>
<h1>Food Safety Checklist</h1>
<p>Quietdesk keeps Food Safety Checklist on one screen so a restaurant team in Warsaw can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietdesk keeps</h2>
<p class="lede">These six books are the operating record for Food Safety Checklist. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Food Safety Checklist</h3><p>Checklist, Site, Checked at, Hazard note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Food Safety Checklist</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietdesk</h3><p>Money record, Due, Chase on, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Person, Phone, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Food Safety Checklist</h3><p>Supplier, Last cost, Preferred, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietdesk</h3><p>Entry, Follow up, Closed, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@food-safety-checklist.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@food-safety-checklist.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
