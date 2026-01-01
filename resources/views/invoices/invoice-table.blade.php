@extends('layouts.app', ['title' => $title])
@section('content')
    <div class="row">
        <div class="col mb-4">
            <h2>{{ $title }}</h2>
        </div>
    </div>
    <div class="row">
        <div class="col mb-4 text-end">
          <a href="{{ Route('invoices.create', $consumer->id) }}" class="btn btn-primary">Create Invoice</a>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Invoice Name</th>
                    <th scope="col">Date</th>
                    <th scope="col">Due Date</th>
                    <th scope="col">Amount</th>
                    <th scope="col" colspan="2">Action</th>
                  </tr>
                </thead>
                <tbody>
                   @foreach ($invoices as $key => $invoice)
                     <tr>
                      <th scope="row">{{ $invoices->firstItem() + $key }}</th>
                      <td>{{ $invoice->name }}</td>
                      <td>{{ $invoice->format_created_at }}</td>
                      <td>{{ $invoice->format_due_dates }}</td>
                      <td>{{ $invoice->format_amount }}</td>
                      <td>
                        <a href="{{ Route('invoices.pdf', $invoice->id) }}" class="btn btn-primary btn-sm rounded" target="blank">View</a>
                        <a href="{{ Route('invoices.edit', $invoice->id) }}" class="btn btn-success btn-sm rounded">Edit</a>
                        </td>
                        <td>
                          <form action="{{ Route('invoices.delete') }}" method="POST">
                            @method('delete')
                            @csrf
                          <input type="hidden" name="id" value="{{ $invoice->id }}" />
                          <button type="submit" class="btn btn-danger btn-sm rounded">Delete</button>
                        </form>
                        </td>
                     </tr>
                   @endforeach
                </tbody>
              </table>
              <div class="row">
                <div class="col">{{ $invoices->links() }}</div>
              </div>
        </div>
    </div> 
@endsection