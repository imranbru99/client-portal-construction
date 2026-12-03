@extends('layouts.app')
@section('title', 'Driftyard')
@section('meta_description', 'Driftyard in Kathmandu: For construction in Kathmandu, Driftyard uses Client Portal Construction instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Kathmandu · Construction</p>
<h1>Client Portal Construction</h1>
<p>Driftyard in Kathmandu: For construction in Kathmandu, Driftyard uses Client Portal Construction instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Driftyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Driftyard keeps</h2>
<p class="lede">These six books are the operating record for Client Portal Construction. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Client Portal Construction</h3><p>Job code, Site, Cost to date, Safe to work</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Client Portal Construction</h3><p>Account, Contact, Open balance, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Driftyard</h3><p>Reference, Approved, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Kathmandu</h3><p>Phone, Skill, Review, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Client Portal Construction</h3><p>Supplier SKU, Pack quantity, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Driftyard</h3><p>Owner, What happened, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Driftyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@client-portal-construction.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@client-portal-construction.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
