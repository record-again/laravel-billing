@extends('layouts.app', ['title' => $title])
@section('content')
    <div class="row">
        <div class="col mb-4">
            <h2>{{ $title }}</h2>
        </div>
    </div>
    <div class="row">
        @if (Session::has('success'))
        <div class="block mt-2 mb-4 p-2 rounded bg-success text-white">
            {{ Session::get('success') }}
        </div>
        @endif
    </div>
    <div class="row">
        <form action="{{ Route('invoices.update') }}" method="POST">
            @method('put')
            @csrf
            <div class="col">
                <div class="mb-5">
                    <label for="status" class="form-label">Status</label>
                    <input type="hidden" name="id" value="{{ $invoice->id }}" />
                    <select name="status" id="status" class="form-select">
                        <option value="unpaid" {{ $invoice->status == 'unpaid' ? 'selected' : '' }}>UNPAID</option>
                        <option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>PAID</option>
                    </select>
                    @error('name')
                        <div class="block mt-2 mb-4 p-2 rounded bg-danger text-white">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="row mb-3">
                    <div class="col text-start">
                        <a href="{{ Route('invoices.consumer', $invoice->user->id) }}" class="btn btn-warning">BACK</a>
                    </div>
                    <div class="col text-end">
                        <button type="submit" class="btn btn-primary">UPDATE</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection