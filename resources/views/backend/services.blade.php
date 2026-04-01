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
            {{ __('Services') }}
        </h2>
        <div class="flex space-x-2">
            <button id="add-service-btn" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Add New Service</span>
            </button>
        </div>
    </div>
    <div class="py-3">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="px-6 py-6 overflow-x-auto bg-white dark:bg-gray-800 shadow-lg rounded-xl border border-gray-200 dark:border-gray-700">
                <table id="services-table" class="table tabl-striped table-bordered min-w-full divide-y divide-gray-200 dark:divide-gray-700 border border-gray-200 dark:border-gray-700 rounded-lg m-10">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">SL No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Caption</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Short Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Icon</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div id="service-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden modal-xl">
        <div class="relative top-20 mx-auto p-5 border w-[1300px] shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3">
                <h3 id="modal-title" class="text-lg font-medium text-gray-900 dark:text-gray-100">Add New Service</h3>
                <form id="service-form" class="mt-4" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST">
                    <input type="hidden" name="service_id" id="service-id">
                    <div class="mb-4">
                        <label for="caption" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Caption</label>
                        <input type="text" name="caption" id="caption" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100" required>
                    </div>
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-1">
                            <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Content</label>
                            <button type="button" id="insert-tabs-content-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white text-xs font-bold py-1 px-2 rounded">
                                + Insert FAQ Tabs
                            </button>
                        </div>
                        <textarea name="content" id="content" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100"></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="short_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Short Description</label>
                        <textarea name="short_description" id="short_description" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100"></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Icon</label>
                        <input type="file" name="icon" id="icon" accept="image/*" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">
                        <p id="icon-note" class="mt-1 text-sm text-gray-500">Leave empty to keep current icon</p>
                    </div>
                    <div class="mb-4">
                        <label for="slider_images" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slider Images(837 × 552 px)</label>
                        <input type="file" name="slider_images[]" id="slider_images" accept="image/*" multiple class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">
                        <div id="existing-images-container" class="flex flex-wrap gap-2 mt-2"></div>
                    </div>
                    <div class="mb-4">
                        <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sort Order</label>
                        <input type="number" name="sort_order" id="sort-order" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">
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
    <script src="https://cdn.ckeditor.com/4.22.1/standard-all/ckeditor.js"></script>
    <script>
        // Set up AJAX to include CSRF token in headers
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Function to initialize CKEditor 4 (call when modal is shown)
        let editorInstance = null;
        function initEditor() {
            return new Promise((resolve, reject) => {
                try {
                    editorInstance = CKEDITOR.replace('content', {
                        extraPlugins: 'colorbutton,colordialog,font,justify',
                        allowedContent: true, // Allows all HTML (ideal for Bootstrap tabs)
                        versionCheck: false,  // Disables the "upgrade to LTS" console warning
                        height: 300,
                        toolbar: [
                            { name: 'document', items: [ 'Source', '-', 'NewPage', 'Preview', '-', 'Templates' ] },
                            { name: 'clipboard', items: [ 'Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo' ] },
                            { name: 'editing', items: [ 'Find', 'Replace', '-', 'SelectAll' ] },
                            '/',
                            { name: 'basicstyles', items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat' ] },
                            { name: 'paragraph', items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl' ] },
                            { name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
                            { name: 'insert', items: [ 'Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe' ] },
                            '/',
                            { name: 'styles', items: [ 'Styles', 'Format', 'Font', 'FontSize' ] },
                            { name: 'colors', items: [ 'TextColor', 'BGColor' ] },
                            { name: 'tools', items: [ 'Maximize', 'ShowBlocks' ] }
                        ]
                    });

                    // Enable Tab key to insert spaces
                    editorInstance.on('key', function(evt) {
                        if (evt.data.keyCode === 9) { // Tab key
                            editorInstance.insertHtml('&nbsp;&nbsp;&nbsp;&nbsp;');
                            evt.cancel();
                            return false;
                        }
                    });

                    resolve(editorInstance);
                } catch(e) {
                    reject(e);
                }
            });
        }
        function destroyEditor() {
            if (CKEDITOR.instances.content) {
                CKEDITOR.instances.content.destroy();
            }
        }

        $(document).ready(function() {
            $('#insert-tabs-content-btn').on('click', function() {
                if(CKEDITOR.instances.content) {
                    const tabsHtml = `
<div class="faq-tabs my-4">
    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-toggle="tab" type="button" role="tab">General FAQs</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-toggle="tab" type="button" role="tab">Pricing FAQs</button>
        </li>
    </ul>
    <div class="tab-content p-4 border border-top-0">
        <div class="tab-pane fade show active" role="tabpanel">
            <h4><strong>Q: Question 1 goes here?</strong></h4>
            <p>A: Answer 1 goes here.</p>
            <hr>
            <h4><strong>Q: Question 2 goes here?</strong></h4>
            <p>A: Answer 2 goes here.</p>
        </div>
        <div class="tab-pane fade" role="tabpanel">
            <h4><strong>Q: Pricing question?</strong></h4>
            <p>A: Pricing answer.</p>
        </div>
    </div>
</div><p>&nbsp;</p>`;
                    const viewFragment = editorInstance.data.processor.toView(tabsHtml);
                    const modelFragment = editorInstance.data.toModel(viewFragment);
                    editorInstance.model.insertContent(modelFragment);
                }
            });

            $('#services-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("services.data") }}',
                columns: [
                    { 
                        data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false 
                    },
                    { data: 'caption' },
                    { data: 'short_description' },
                    { 
                        data: 'icon',
                        render: function(data, type, row) {
                            if (data) {
                                return '<img src="/' + data + '" alt="Service Icon" class="w-8 h-8 object-cover rounded border">';
                            }
                            return '<span class="text-gray-400">No Icon</span>';
                        },
                        orderable: false
                    },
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
                    { width: '80px', targets: 3 },
                    { width: '120px', targets: 4 }
                ]
            });

            // Modal functionality
            $('#add-service-btn').on('click', function() {
                resetModal();
                $('#modal-title').text('Add New Service');
                $('#submit-btn').text('Add');
                $('#form-method').val('POST');
                $('#icon-note').hide();
                $('#service-modal').removeClass('hidden');
                initEditor();
            });

            $('#close-modal').on('click', function() {
                $('#service-modal').addClass('hidden');
                destroyEditor();
            });

            // Edit button
            $(document).on('click', '.edit-btn', function() {
                var id = $(this).data('id');
                $.get('{{ route("services.index") }}/' + id + '/edit', function(data) {
                    resetModal();
                    $('#modal-title').text('Edit Service');
                    $('#submit-btn').text('Update');
                    $('#form-method').val('PUT');
                    $('#service-id').val(data.id);
                    $('#caption').val(data.caption);
                    $('#short_description').val(data.short_description);                    
                    $('#service-modal').removeClass('hidden');
                    initEditor().then(editor => {
                        editor.setData(data.content);
                    });
                    $('#sort-order').val(data.sort_order);
                    $('#icon-note').show();

                    if(data.images && data.images.length > 0) {
                        var html = '';
                        data.images.forEach(function(img) {
                            html += `<div class="relative inline-block m-1 image-wrapper" id="img-wrapper-${img.id}">
                                        <img src="/${img.image_path}" class="w-20 h-20 object-cover rounded border">
                                        <button type="button" class="absolute top-0 right-0 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs delete-slider-img" data-img-id="${img.id}">X</button>
                                      </div>`;
                        });
                        $('#existing-images-container').html(html);
                    }

                }).fail(function(xhr) {
                    alert('Error loading service data: ' + xhr.responseJSON.message);
                });
            });

            // Delete button
            $(document).on('click', '.delete-btn', function() {
                var id = $(this).data('id');
                if (confirm('Are you sure you want to delete this service?')) {
                    $.ajax({
                        url: '{{ route("services.index") }}/' + id,
                        method: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            alert(response.success);
                            $('#services-table').DataTable().ajax.reload();
                        },
                        error: function(xhr) {
                            alert('Error: ' + xhr.responseJSON.message);
                        }
                    });
                }
            });

            $(document).on('click', '.delete-slider-img', function() {
                var imgId = $(this).data('img-id');
                if(confirm('Are you sure you want to delete this image?')) {
                    $.ajax({
                        url: '/admin/services/image/' + imgId,
                        method: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('#img-wrapper-' + imgId).remove();
                        },
                        error: function(xhr) {
                            alert('Error deleting image.');
                        }
                    });
                }
            });

            $('#service-form').on('submit', function(e) {
                e.preventDefault();

                // copy editor data into textarea before submitting
                if (CKEDITOR.instances.content) {
                    $('#content').val(CKEDITOR.instances.content.getData());
                }

                var formData = new FormData(this);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                var method = $('#form-method').val();
                var url = '{{ route("services.store") }}';
                if (method === 'PUT') {
                    url = '{{ route("services.index") }}/' + $('#service-id').val();
                }

                $.ajax({
                    url: url,
                    method: 'POST', // Always use POST for method spoofing
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        alert(response.success);
                        $('#service-modal').addClass('hidden');
                        $('#service-form')[0].reset();
                        $('#services-table').DataTable().ajax.reload();
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseJSON.message);
                    }
                });
            });

            function resetModal() {
                $('#service-form')[0].reset();
                $('#service-id').val('');
                $('#form-method').val('POST');
                $('#existing-images-container').html('');
                // destroy editor if exists
                destroyEditor();
            }
        });
    </script>
    @endpush
</x-app-layout>