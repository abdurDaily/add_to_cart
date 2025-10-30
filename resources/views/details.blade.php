@extends('frontend.layout')
@section('frontend_content')
    <div class="container">
        <h1>Cart Details</h1>
        <table class="table table-striped table-bordered">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Image</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
            @php $grandTotal = 0; @endphp
            @foreach (session('cart', []) as $key => $cart)
                @php $subtotal = $cart['qty'] * $cart['price']; @endphp
                @php $grandTotal += $subtotal; @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $cart['title'] }}</td>
                    <td><img width="100" src="{{ asset('storage/product/' . $cart['image']) }}" alt=""></td>
                    <td>{{ $cart['price'] }} Tk</td>
                    <td>
                        <a href="{{ route('dashboard.add.to.cart.decrease', $key) }}" class="btn btn-sm btn-secondary">-</a>
                        <span class="mx-2">{{ $cart['qty'] }}</span>
                        <a href="{{ route('dashboard.add.to.cart.increase', $key) }}" class="btn btn-sm btn-primary">+</a>
                    </td>
                    <td>{{ $subtotal }} Tk</td>
                    <td>
                        <a class="btn btn-danger btn-sm" href="{{ route('dashboard.add.to.cart.delete', $key) }}">Delete</a>
                    </td>
                </tr>
            @endforeach
            <tr>
                <td colspan="5" class="text-end"><strong>Grand Total:</strong></td>
                <td colspan="2"><strong>{{ $grandTotal }} Tk</strong></td>
            </tr>
        </table>
        <div class="order-confirm my-5 text-end">
            <a href="{{ route('dashboard.confirm.order') }}" class="btn btn-success ">Confirm Order</a>
        </div>
    </div>
@endsection