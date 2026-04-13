@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Lendings Table</h1>

        <div>
            <a href="{{ route('lendings.export')}}" class="btn btn-success">export excel</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalLendingAdd">+ Add</button>
        </div>
    </div>

    <table class="table table-bordered table-striped text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Items</th>
                <th>Total</th>
                <th>Ket</th>
                <th>Date</th>
                <th>Returned</th>
                <th>Edited By</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($lendings as $index => $l)
            <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $l->name }}</td>

                {{-- Items --}}
                <td>
                    @foreach($l->lendingDetails as $d)
                        {{ $d->item->name }} <br>
                    @endforeach
                </td>

                {{-- Total --}}
                <td>
                    @foreach($l->lendingDetails as $d)
                        {{ $d->total }} <br>
                    @endforeach
                </td>

                <td>{{ $l->ket }}</td>

                <td>{{ \Carbon\Carbon::parse($l->date)->format('d F Y') }}</td>

                <td>
                    {{ $l->return_date ? \Carbon\Carbon::parse($l->return_date)->format('d F Y') 
                        : '-' 
                    }}
                </td>

                <td>{{ $l->edited_by }}</td>

                <td>
                    @if(!$l->return_date)
                        <form action="{{ route('lendings.return', $l->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-warning btn-sm">Returned</button>
                        </form>
                    @endif

                    <form action="{{ route('lendings.destroy', $l->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
</table>

{{-- modal Add Lending --}}
<div class="modal fade" id="modalLendingAdd">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('lendings.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Lending</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-2">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div id="items-wrapper">

                        <div class="row mb-2 item-row">
                            <div class="col-6">
                                <select name="items[]" class="form-control" required>
                                    <option disabled selected>Pilih Item</option>
                                    @foreach($items as $i)
                                        <option value="{{ $i->id }}">
                                            {{ $i->name }} ({{ $i->available() }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-4">
                                <input type="number" name="totals[]" class="form-control" placeholder="Total" required>
                            </div>

                            <div class="col-2">
                                <button type="button" class="btn btn-danger remove">X</button>
                            </div>
                        </div>

                    </div>

                    <button type="button" id="add-more" class="btn btn-sm btn-secondary">
                        + More
                    </button>

                    <div class="mt-2">
                        <label>Ket</label>
                        <textarea name="ket" class="form-control"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Submit</button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.getElementById('add-more').addEventListener('click', function () {

    let html = `
    <div class="row mb-2 item-row">
        <div class="col-6">
            <select name="items[]" class="form-control">
                @foreach($items as $i)
                    <option value="{{ $i->id }}">
                        {{ $i->name }} ({{ $i->available() }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-4">
            <input type="number" name="totals[]" class="form-control" placeholder="Total">
        </div>

        <div class="col-2">
            <button type="button" class="btn btn-danger remove">X</button>
        </div>
    </div>
    `;

    document.getElementById('items-wrapper').insertAdjacentHTML('beforeend', html);
});

document.addEventListener('click', function(e){
    if(e.target.classList.contains('remove')){
        e.target.closest('.item-row').remove();
    }
});
</script>
@endpush