@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Paiement en ligne</h2>
    <form action="{{ route('create.session') }}" method="POST">
        @csrf
        <button class="btn btn-primary" type="submit">Payer avec Stripe</button>
    </form>
</div>
@endsection
