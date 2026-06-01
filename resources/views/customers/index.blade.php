@extends('layouts.app')

@section('title', 'Customers')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css">
<style>
    .dt-container { padding: 0; }
    .dt-layout-row:first-child { margin-bottom: 1rem; }
    .dt-search label { display: flex; align-items: center; gap: 0.5rem; }
    .dt-search input { border: 1px solid #d1d5db; border-radius: 0.375rem; padding: 0.375rem 0.75rem; }
    .dt-length select { border: 1px solid #d1d5db; border-radius: 0.375rem; padding: 0.25rem 1.5rem 0.25rem 0.5rem; }
    table.dataTable { width: 100% !important; }
    table.dataTable thead th { border-bottom: 2px solid #e5e7eb; font-weight: 600; color: #374151; }
    table.dataTable tbody td { border-bottom: 1px solid #e5e7eb; padding: 0.5rem 0.75rem; }
    table.dataTable tbody tr:hover { background-color: #f9fafb; }
    .dt-paging nav { display: flex; gap: 0.25rem; }
    .dt-paging nav .dt-paging-button { padding: 0.25rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.25rem; background: white; cursor: pointer; }
    .dt-paging nav .dt-paging-button.current { background: #2563eb; color: white; border-color: #2563eb; }
    .dt-paging nav .dt-paging-button:hover:not(.current) { background: #f3f4f6; }
</style>
@endpush

@section('content')
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Customers</h1>
            <div class="flex gap-3">
                <button id="edit-selected" disabled
                        class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 disabled:opacity-50 disabled:cursor-not-allowed transition text-sm font-medium">
                    Edit Selected
                </button>
                <a href="{{ url('/customers/create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition text-sm font-medium">
                    Add New
                </a>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-lg overflow-hidden px-6 py-4">
            <table id="customers-table" class="w-full text-left text-sm text-gray-700">
                <thead>
                    <tr>
                        <th class="w-10"></th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>Phone</th>
                        <th>Postbox</th>
                        <th>Region</th>
                        <th>Company</th>
                        <th>Contact Email</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script>
    window.jQuery = window.$ = $;

    (function() {
        const params = new URLSearchParams(window.location.search);
        if (params.get('saved') === '1' && window.opener && !window.opener.closed) {
            window.opener.location.reload();
            window.close();
        }
    })();

    const table = $('#customers-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("customers.data") }}',
            type: 'GET'
        },
        columns: [
            { data: 'radio', name: 'radio', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'address', name: 'address' },
            { data: 'city', name: 'city' },
            { data: 'phone', name: 'phone' },
            { data: 'postbox', name: 'postbox' },
            { data: 'region', name: 'region' },
            { data: 'company', name: 'company' },
            { data: 'contact_email', name: 'contact_email' },
        ],
        pageLength: 10,
        lengthMenu: [[10, 20, 50, 100], [10, 20, 50, 100]],
        order: [[1, 'asc']],
        language: {
            search: 'Search:',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            infoEmpty: 'No entries found',
            infoFiltered: '(filtered from _MAX_ total entries)',
            zeroRecords: 'No matching records found'
        },
        drawCallback: function () {
            const selected = $('input[name="selected_id"]:checked').length;
            $('#edit-selected').prop('disabled', selected === 0);
        }
    });

    $(document).on('change', 'input[name="selected_id"]', function () {
        $('#edit-selected').prop('disabled', false);
    });

    $('#edit-selected').on('click', function () {
        const checked = $('input[name="selected_id"]:checked');
        if (checked.length > 0) {
            const id = checked.val();
            window.open('{{ url("/customers") }}/' + id + '/edit', '_blank');
        }
    });
</script>
@endpush
