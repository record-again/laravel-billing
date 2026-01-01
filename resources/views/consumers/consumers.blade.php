@extends('layouts.app', ['title' => $title])
@section('content')
    <div class="row">
        <div class="col mb-4">
            <h2>Consumers</h2>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Role</th>
                    <th scope="col" colspan="2">Action</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach ($consumers as $key => $consumer)
                    <tr>
                        <th scope="row">{{ $consumers->firstItem() + $key }}</th>
                        <td>{{ $consumer->name }}</td>
                        <td>{{ $consumer->email }}</td>
                        <td>{{ Str::upper($consumer->role) }}</td>
                        <td>
                          <x-table-button :items="[
                          [
                            'style' => 'btn-primary',
                            'label' => 'Invoices',
                            'route' => 'invoices.consumer',
                            'consumer_id' => $consumer->id
                          ],
                          [
                            'style' => 'btn-success',
                            'label' => 'Edit',
                            'route' => 'consumers.edit',
                            'consumer_id' => $consumer->id
                          ]
                          ]" />
                        </td>
                        <td>
                          <form action="{{ Route('consumers.delete') }}" method="POST">
                            @method('delete')
                            @csrf
                          <input type="hidden" name="id" value="{{ $consumer->id }}" />
                          <button type="submit" class="btn btn-danger btn-sm rounded">Delete</button>
                        </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
              </table>
              <div class="row">
                <div class="col">{{ $consumers->links() }}</div>
              </div>
        </div>
    </div> 
@endsection