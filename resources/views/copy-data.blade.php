@extends('layouts.app')

@section('title', 'Copy Data')

@section('content')
    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Copy Customer Data</h1>

        <div class="bg-white shadow-sm rounded-lg p-6">
            <p class="text-gray-600 mb-6">Click the button below to copy all records from the <strong>Customer</strong> table to the <strong>Customer2</strong> table.</p>

            <div id="alert" class="hidden mb-4 p-4 rounded-lg"></div>

            <button id="copy-btn"
                    class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition font-medium">
                Copy Data
            </button>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    window.jQuery = window.$ = $;

    $('#copy-btn').on('click', function () {
        const btn = $(this);
        const alert = $('#alert');

        btn.prop('disabled', true).text('Copying...');
        alert.addClass('hidden');

        $.ajax({
            url: '/api/copy-data',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                alert.removeClass('hidden')
                     .addClass('bg-green-100 text-green-700')
                     .removeClass('bg-red-100 text-red-700')
                     .text(res.message);
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'An error occurred while copying data.';
                alert.removeClass('hidden')
                     .addClass('bg-red-100 text-red-700')
                     .removeClass('bg-green-100 text-green-700')
                     .text(msg);
            },
            complete: function () {
                btn.prop('disabled', false).text('Copy Data');
            }
        });
    });
</script>
@endpush
