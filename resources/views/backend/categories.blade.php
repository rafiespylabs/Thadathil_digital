<x-app-layout>
    @push('styles')
    <style>
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            display: inline-block;
            margin-bottom: 1rem;
        }
        .dataTables_wrapper .dataTables_filter {
            float: right;
            text-align: right;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
            margin-left: 0.5rem;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.25rem 0.5rem;
            margin: 0 0.5rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 0.375rem !important;
            padding: 0.25rem 0.75rem !important;
            margin: 0 2px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #4f46e5 !important;
            color: white !important;
            border: none !important;
        }
    </style>
    @endpush
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Categories') }}
        </h2>
        <div class="flex space-x-2">
            <button id="add-category-btn" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Add New Category</span>
            </button>
        </div>
    </div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="px-6 py-6 overflow-x-auto bg-white dark:bg-gray-800 shadow-lg rounded-xl border border-gray-200 dark:border-gray-700">
                <table id="categories-table" class="table tabl-striped table-bordered min-w-full divide-y divide-gray-200 dark:divide-gray-700 border border-gray-200 dark:border-gray-700 rounded-lg m-10">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">SL No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div id="category-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-[500px] shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3">
                <h3 id="modal-title" class="text-lg font-medium text-gray-900 dark:text-gray-100">Add New Category</h3>
                <form id="category-form" class="mt-4" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST">
                    <input type="hidden" name="category_id" id="category-id">
                    <div class="mb-4">
                        <label for="category_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                        <input type="text" name="category_name" id="category_name" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100" required>
                    </div>
                    <div class="flex items-center justify-between">
                        <button type="submit" id="submit-btn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Add
                        </button>
                        <button type="button" id="close-modal" class="text-gray-600 hover:text-gray-900 dark:text-gray-400">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        // Set up AJAX to include CSRF token in headers
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            $('#categories-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("categories.data") }}',
                columns: [
                    { 
                        data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false 
                    },
                    { data: 'category_name',name:'category_name' },
                    { data: 'actions', orderable: false, searchable: false }
                ],
                responsive: true,
                pagingType: 'full_numbers',
                lengthMenu: [10, 25, 50, 100],
                pageLength: 10,
                order: [[1, 'asc']], // Order by caption instead of ID
                columnDefs: [
                    { width: '60px', targets: 0 },
                    { width: '150px', targets: 1 },
                    { width: '300px', targets: 2 },
                ]
            });

            // Modal functionality
            $('#add-category-btn').on('click', function() {
                resetModal();
                $('#modal-title').text('Add New Category');
                $('#submit-btn').text('Add');
                $('#form-method').val('POST');
                $('#icon-note').hide();
                $('#category-modal').removeClass('hidden');
            });

            $('#close-modal').on('click', function() {
                $('#category-modal').addClass('hidden');
            });

            // Edit button
            $(document).on('click', '.edit-btn', function() {
                var id = $(this).data('id');
                $.get('{{ route("categories.index") }}/' + id + '/edit', function(data) {
                    resetModal();
                    $('#modal-title').text('Edit Category');
                    $('#submit-btn').text('Update');
                    $('#form-method').val('PUT');
                    $('#category-id').val(data.id);
                    $('#category_name').val(data.category_name);
                    $('#icon-note').show();
                    $('#category-modal').removeClass('hidden');
                }).fail(function(xhr) {
                    alert('Error loading category data: ' + xhr.responseJSON.message);
                });
            });

            // Delete button
            $(document).on('click', '.delete-btn', function() {
                var id = $(this).data('id');
                if (confirm('Are you sure you want to delete this category?')) {
                    $.ajax({
                        url: '{{ route("categories.index") }}/' + id,
                        method: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            alert(response.success);
                            $('#categories-table').DataTable().ajax.reload();
                        },
                        error: function(xhr) {
                            alert('Error: ' + xhr.responseJSON.message);
                        }
                    });
                }
            });

            $('#category-form').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                
                var method = $('#form-method').val();
                var url = '{{ route("categories.store") }}';
                if (method === 'PUT') {
                    url = '{{ route("categories.index") }}/' + $('#category-id').val();
                }
                
                $.ajax({
                    url: url,
                    method: 'POST', // Always use POST for method spoofing
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        alert(response.success);
                        $('#category-modal').addClass('hidden');
                        $('#category-form')[0].reset();
                        $('#categories-table').DataTable().ajax.reload();
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseJSON.message);
                    }
                });
            });

            function resetModal() {
                $('#category-form')[0].reset();
                $('#category-id').val('');
                $('#form-method').val('POST');
            }
        });
    </script>
    @endpush
</x-app-layout>