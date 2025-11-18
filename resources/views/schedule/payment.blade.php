@extends('templates.app')

@section('content')
<div class="container card my-5 p-4">
    <div class="card body">
        <h5 class="text-center">selesaikan pembayaran</h5>
        <img src="{{ asset('storage/'. $ticket['ticketpayment']['barcode']) }}" class="d-block mx-auto"
        mb-4>
        <div class="w-50 d-block mx-auto">
            <div class="d-flex justify-content-between">
                <p>{{ $ticket['quantity'] }} Tiket</p>
                <P><b>{{ implode(',',$ticket['rows_of_seats']) }}</b></P>
            </div>
            <div class="d-flex justify-content-between">
                <p>harga tiket</p>
                <p><b>Rp.{{ number_format($ticket['schedule']['price'],0,
                ',',',') }} x{{ $ticket['quentity'] }}</b></p>
            </div>
            <div class="d-flex justify-content-between">
                <p>biaya layanan</p>
                <p><b>Rp.4.000 X{{ $ticket['quentity'] }}</b></p>
            </div>
            <div class="d-flex-content-between">
                <P>Promo</P>
                @if ($ticket['promo_id'] != NULL)
                <p><b>{{ $ticket['promo']['type'] =='percent'? $ticket['promo']['discount']. '%' :
                'Rp. ' . number_format($ticket['promo']['discount'], 0,',','.' )}}</b></p>
                @else
                <p><b>-</b></p>
                    
                @endif
            </div>
            <hr>
            <div class="d-flex justify-content-end mb-3">
                @php
                    $price = $ticket['total_price'] +$ticket['service_fee'];
                @endphp
                <b>Rp.{{ number_format($price,0,',','.') }}</b>
            </div>
            <form action="{{ route('tickets.payment.proof',$ticket['id']) }}"
            method="post">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-primary btn-lg btn-block">Sudah Dibayar</button>
            </form>
        </div>

    </div>
</div>
@endsection