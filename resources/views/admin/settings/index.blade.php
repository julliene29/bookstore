
@extends('layouts.admin')

@section('content')

<div class="books-page">

    <div class="page-header">
        <h2>System Settings</h2>
    </div>

    <div class="books-table-wrap" style="padding: 25px;">

        <h3>BookStore Information</h3>

        <p style="margin-top: 15px;">
            <strong>Application Name:</strong> BookStore
        </p>

        <p style="margin-top: 15px;">
            <strong>Currency:</strong> Rwandan Franc (RWF)
        </p>

        <p style="margin-top: 15px;">
            <strong>New User Wallet Balance:</strong> 100,000 RWF
        </p>

        <p style="margin-top: 15px;">
            <strong>Platform:</strong> Online Book Buying System
        </p>

        <p style="margin-top: 15px;">
            <strong>Admin Email:</strong> admin@gmail.com
        </p>

    </div>

</div>

@endsection
