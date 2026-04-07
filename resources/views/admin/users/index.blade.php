@extends('admin.layout')

@section('title', 'Users')

@section('content')

    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold">Users</h2>
        <div class="flex gap-2">
            @can('user.create')
                <button id="addUserBtn" class="bg-blue-600 text-white px-4 py-2 rounded">
                    + Add User
                </button>
            @endcan
            <button id="advanced-filter-btn" class="bg-gray-200 text-gray-800 px-4 py-2 rounded">
                Advanced Filter
            </button>
        </div>
    </div>

    <!-- Advanced Filter -->
    <div id="advanced-filter-panel" class="bg-white p-4 rounded shadow mb-4 hidden">
        <form id="filter-form" class="grid grid-cols-3 gap-4">
            <input type="text" name="name" placeholder="Name" class="border p-2 rounded">
            <input type="email" name="email" placeholder="Email" class="border p-2 rounded">
            <input type="text" name="role" placeholder="Role" class="border p-2 rounded">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded col-span-3">
                Apply Filter
            </button>
        </form>
    </div>

    <!-- Table -->
    <table id="users-table" class="w-full bg-white rounded shadow">
        <thead class="bg-gray-200">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>

@endsection

<!-- MODAL -->
<div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white w-full max-w-xl p-6 rounded shadow relative max-h-screen overflow-y-auto">
        <button id="closeModal" class="absolute top-2 right-2 text-red-500 text-lg">✕</button>
        <div id="modalContent">
            <!-- dynamic content injected here -->
        </div>
    </div>
</div>

@push('scripts')
<script>
$(function () {

    // =====================
    // DATATABLE
    // =====================
    let table = $('#users-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('users.index') }}",
            data: function (d) {
                d.name  = $('input[name=name]').val();
                d.email = $('input[name=email]').val();
                d.role  = $('input[name=role]').val();
            }
        },
        columns: [
            { data: 'name',   name: 'users.name' },
            { data: 'email',  name: 'users.email' },
            { data: 'role',   name: 'role',   orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[0, 'asc']]
    });

    // =====================
    // HELPERS
    // =====================
    function openModal(url) {
        $('#modalContent').html('<p class="text-center py-6">Loading...</p>');
        $('#userModal').removeClass('hidden');

        $.get(url, function (html) {
            $('#modalContent').html(html);
        }).fail(function () {
            $('#modalContent').html('<p class="text-red-500 text-center">Failed to load. Try again.</p>');
        });
    }

    function closeModal() {
        $('#userModal').addClass('hidden');
        $('#modalContent').html('');
    }

    // =====================
    // FILTER TOGGLE
    // =====================
    $('#advanced-filter-btn').on('click', function () {
        $('#advanced-filter-panel').toggleClass('hidden');
    });

    $('#filter-form').on('submit', function (e) {
        e.preventDefault();
        table.ajax.reload();
    });

    // =====================
    // OPEN CREATE MODAL
    // =====================
    $('#addUserBtn').on('click', function () {
        openModal("{{ route('users.create') }}");
    });

    // =====================
    // OPEN EDIT MODAL
    // =====================
    $(document).on('click', '.editUserBtn', function () {
        let userId = $(this).data('id');
        openModal("{{ url('users') }}/" + userId + "/edit");
    });

    // =====================
    // CLOSE MODAL
    // =====================
    $(document).on('click', '#closeModal', closeModal);

    // Close on backdrop click
    $('#userModal').on('click', function (e) {
        if ($(e.target).is('#userModal')) closeModal();
    });

    // =====================
    // UNIFIED FORM SUBMIT (create + edit both use id="userForm")
    // =====================
    $(document).on('submit', '#userForm', function (e) {
        e.preventDefault();

        let form   = $(this);
        let url    = form.attr('action');
        let method = form.find('input[name="_method"]').val() || 'POST';

        $.ajax({
            url:    url,
            method: 'POST',         // Laravel tunnels PUT via _method
            data:   form.serialize(),

            success: function () {
                closeModal();
                table.ajax.reload(null, false); // false = stay on current page
                // swap alert() for a toast if you have one
                alert('Saved successfully.');
            },

            error: function (xhr) {
                // Re-inject the server response (with validation errors) back into the modal
                $('#modalContent').html(xhr.responseText);
            }
        });
    });

});
</script>
@endpush
