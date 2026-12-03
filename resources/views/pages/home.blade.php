@extends('layouts.app')
@section('title', 'Willowroom')
@section('meta_description', 'Willowroom\'s Education Training Material is the education record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Education</p>
<h1>Education Training Material</h1>
<p>Willowroom\'s Education Training Material is the education record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Willowroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Willowroom keeps</h2>
<p class="lede">These six books are the operating record for Education Training Material. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Education Training Material</h3><p>Learner code, Course, Session date, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Education Training Material</h3><p>Learner, Guardian, Attendance, Learner note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowroom</h3><p>Reference, Chase on, Receipt sent, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Phone, Hired, Hours this week, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Education Training Material</h3><p>Ships from, Supply note, Currency, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowroom</h3><p>Location, What happened, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Willowroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@education-training-material.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@education-training-material.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
