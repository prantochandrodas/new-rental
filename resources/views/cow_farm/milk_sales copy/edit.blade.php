@extends('layouts.app')

@section('content')

<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        Edit Milk Sale
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('milk_sales.update', $milkSale->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="distribution_party_id" class="form-label">Distribution Party</label>
                                    <select name="distribution_party_id" id="distribution_party_id" class="form-control">
                                        <option value="">Select Party</option>
                                        @foreach($distributionParties as $party)
                                            <option value="{{ $party->id }}" {{ $milkSale->distribution_party_id == $party->id ? 'selected' : '' }}>{{ $party->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="customer_type_id" class="form-label">Customer Type</label>
                                    <select name="customer_type_id" id="customer_type_id" class="form-control">
                                        <option value="">Select Customer</option>
                                        @foreach($customerTypes as $type)
                                            <option value="{{ $type->id }}" {{ $milkSale->customer_type_id == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="product_items_id" class="form-label">Product</label>
                                    <select name="product_items_id" id="product_items_id" class="form-control">
                                        <option value="">Select Product</option>
                                        @foreach($productItems as $item)
                                            <option value="{{ $item->id }}" {{ $milkSale->product_items_id == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="text" name="price" id="price" class="form-control" value="{{ $milkSale->price }}">
                                </div>
                                <div class="mb-3">
                                    <label for="liter" class="form-label">Liter</label>
                                    <input type="text" name="liter" id="liter" class="form-control" value="{{ $milkSale->liter }}">
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date" class="form-label">Date</label>
                                    <input type="date" name="date" id="date" class="form-control" value="{{ $milkSale->date }}">
                                </div>
                                <div class="mb-3">
                                    <label for="total_price" class="form-label">Total Price</label>
                                    <input type="text" name="total_price" id="total_price" class="form-control" value="{{ $milkSale->total_price }}">
                                </div>
                                <div class="mb-3">
                                    <label for="milk_payments_id" class="form-label">Payment Method</label>
                                    <select name="milk_payments_id" id="milk_payments_id" class="form-control">
                                        <option value="">Select Payment Method</option>
                                        @foreach($milkPayments as $milkPayment)
                                            <option value="{{ $milkPayment->id }}" {{ $milkSale->milk_payments_id == $milkPayment->id ? 'selected' : '' }}>{{ $milkPayment->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="payment" class="form-label">Payment</label>
                                    <input type="text" name="payment" id="payment" class="form-control" value="{{ $milkSale->payment }}">
                                </div>
                                <div class="mb-3">
                                    <label for="deu" class="form-label">Deu</label>
                                    <input type="text" name="deu" id="deu" class="form-control" value="{{ $milkSale->deu }}">
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="note" class="form-label">Note</label>
                                <textarea name="note" id="note" class="form-control">{{ $milkSale->note }}</textarea>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-success">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
