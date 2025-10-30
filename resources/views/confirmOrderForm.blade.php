@extends('frontend.layout')
@section('frontend_content')
<div class="container">
    <h1>Confirm Order
    </h1>

    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h4>your info</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.order') }}" method="post">
                        @csrf
                        <input type="text" placeholder="name" class="form-control p-2 mb-2" name="name">
                        <input type="text" placeholder="phone number" class="form-control p-2 mb-2" name="phone">
                        <button class="btn btn-primary">submit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h1>your order summary</h1>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>#</th>
                            <th>image</th>
                            <th>Title</th>
                            <th>Total</th>
                        </tr>
                        @if (session('cart', []))
                        @php
                        $total = 0;
                        @endphp
                        @forelse (session('cart',[]) as $key=>$cart)
                        {{ $total += $cart['qty'] * $cart['price'] }}
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><img width="100" src="{{ asset('storage/product/' . $cart['image']) }}" alt=""></td>
                            <td>{{ $cart['title'] }}</td>
                            <td>{{ $cart['qty'] }} * {{ $cart['price'] }} = {{ $cart['qty'] * $cart['price'] }}</td>
                        </tr>
                        @empty
                        <p>no cart found</p>
                        @endforelse

                        <tr  class="text-end">
                            <td colspan="4"><h4>Sub Total = {{ $total }}</h4></td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection