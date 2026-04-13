@extends('layout')

@section('content')
<div >
    <h1>Data Items</h1>

    <div >
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Total</th>
                    <th>Lending</th>
                    <th>Available</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($items as $index =>$item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->category->name }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->total }}</td>
                    <td>{{ $item->lendingTotal() }}</td>
                    <td>{{ $item->available() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection