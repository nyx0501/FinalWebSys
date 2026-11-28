@extends('layouts.app')

@section('title', 'About')

@section('content')
    <div class="card">
        <h1>About</h1>
        <p>This Point of Sale (POS) system is the IT0049 (Web System Technologies) Midterm Project, built
           with the Laravel framework and the MVC pattern.</p>
        <ul>
            <li><strong>Route</strong> &mdash; <code>routes/web.php</code> decides which controller method runs, and which routes need a login.</li>
            <li><strong>Controller &amp; Form Request</strong> &mdash; validate input and coordinate the work.</li>
            <li><strong>Service</strong> &mdash; <code>SalesService</code> records a sale and updates stock; <code>ImageService</code> prepares uploaded images.</li>
            <li><strong>Model</strong> &mdash; Eloquent models for products, customers, staff (users) and sales.</li>
            <li><strong>View</strong> &mdash; Blade templates render the pages.</li>
        </ul>
        <p><strong>Author:</strong> Thomas Cedric M. Smith (TB31)</p>
    </div>
@endsection