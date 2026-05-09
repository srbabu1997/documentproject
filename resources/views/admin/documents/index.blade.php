@extends('layouts.app')

@section('title','Documents')

@section('content')

<style>
.page-container {
    max-width: 1000px;
    margin: 40px auto;
    color: #fff;
}

.card-box {
    background: #0f172a;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #1e293b;
}

.flex-between {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-primary {
    background: #2563eb;
    color: white;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
}

.btn-primary:hover {
    background: #1d4ed8;
}

.table-custom {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.table-custom thead {
    background: #1e293b;
}

.table-custom th,
.table-custom td {
    padding: 12px;
    text-align: left;
    font-size: 14px;
}

.table-custom th {
    color: #94a3b8;
}

.table-custom tbody tr {
    border-bottom: 1px solid #1e293b;
    transition: 0.2s;
}

.table-custom tbody tr:hover {
    background: #1e293b;
}

.badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.badge-free {
    background: #16a34a;
}

.badge-paid {
    background: #f59e0b;
}

.actions {
    display: flex;
    gap: 10px;
}

.btn-edit {
    background: #3b82f6;
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
}

.btn-delete {
    background: #dc2626;
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    font-size: 13px;
}

.btn-delete:hover {
    background: #b91c1c;
}

/* Pagination */
.pagination {
    margin-top: 20px;
}

.pagination svg {
    width: 16px;
}

</style>

<div class="page-container">
    <div class="card-box">

        <div class="flex-between">
            <h3>All Documents</h3>
            <a href="{{ route('documents.create') }}" class="btn-primary">
                + Add Document
            </a>
        </div>

        <table class="table-custom">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Type</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse($documents as $doc)
                <tr>
                    <td>{{ $doc->title }}</td>
                    <td>₹{{ $doc->price }}</td>
                    <td>
                        @if($doc->is_paid)
                            <span class="badge badge-paid">Paid</span>
                        @else
                            <span class="badge badge-free">Free</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('documents.edit',$doc->id) }}"
                               class="btn-edit">Edit</a>

                            <form action="{{ route('documents.destroy',$doc->id) }}"
                                  method="POST"
                                  onsubmit="return confirmDelete(event)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center; padding:20px;">
                        No documents found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $documents->links() }}
        </div>

    </div>
</div>

<script>
function confirmDelete(e) {
    if (!confirm("Are you sure you want to delete this document?")) {
        e.preventDefault();
        return false;
    }
}
</script>

@endsection
