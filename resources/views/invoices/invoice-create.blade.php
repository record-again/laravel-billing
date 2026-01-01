@extends('layouts.app', ['title' => $title])
@section('content')
    <div class="row">
        <div class="col mb-4">
            <h2>{{ $title }}</h2>
        </div>
    </div>
    <div class="row" x-data="invoiceCreate" x-init="idGenerate({{ $consumer->id }})">
        <div class="col">
            <div class="mb-3">
                <label for="id" class="form-label">Invoice Kode</label>
                <input type="text" class="form-control" name="id" id="id" x-model="records.id">
                <x-alert-input label="id" />
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Invoice Name</label>
                <input type="text" class="form-control" name="name" id="name" x-model="records.name">
                <x-alert-input label="name" />
            </div>
            <template x-for="(item, index) in products">
                <div class="row mb-3">
                    <div class="col">
                        <label for="item_name" class="form-label">Item Name</label>
                        <input type="text" class="form-control" name="name" id="name" :value="item.name" @keyup="inputProduct(event, index)">
                    </div>
                    <div class="col">
                        <label for="item_qty" class="form-label">Qty</label>
                        <input type="text" class="form-control" name="qty" id="item_qty" :value="item.qty" @keyup="inputProduct(event, index)">
                    </div>
                    <div class="col">
                        <label for="item_price" class="form-label">Price</label>
                        <input type="text" class="form-control" name="price" id="item_price" :value="item.price"  x-mask:dynamic="$money($input, ',')" @keyup="inputProduct(event, index)">
                    </div>
                    <div class="col-1 text-end">
                        <label for="item_delete" class="form-label col-12 mb-4"></label>
                        <button type="button" class="btn btn-danger btn-sm" @click="delProduct(index)">X</button>
                    </div>
                </div>
            </template>
            <x-alert-input label="products" />
            <div class="row mb-4">
                <div class="d-grid">
                    <button type="button" class="btn btn-primary" @click="addProduct()">Add Product</button>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col text-end">
                    <label class="form-label fw-bold">Amount</label>
                    <h2><span class="badge bg-success" x-text="records.amount"></span></h2>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col">
                    <label for="due_dates" class="form-label">Due Dates</label>
                    <input type="date" class="form-control" name="due_dates" id="due_dates" x-model="records.due_dates">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col text-start">
                    <a href="{{ Route('invoices.consumer', $consumer->id) }}" class="btn btn-warning">BACK</a>
                </div>
                <div class="col text-end">
                    <button type="button" class="btn btn-primary" @click="submitInvoice()">SUBMIT</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="/js/invoice-create.js"></script>
@endpush