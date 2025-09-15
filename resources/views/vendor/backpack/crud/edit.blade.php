@extends(backpack_view('blank'))

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $crud->getTitle() ?? trans('backpack::crud.edit') }}</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ url($crud->route.'/'.$entry->getKey()) }}" enctype="multipart/form-data">
                        {!! csrf_field() !!}
                        {!! method_field('PUT') !!}
                        @include('crud::form_content', ['fields' => $crud->fields(), 'action' => 'edit'])
                        
                        <!-- Save Buttons -->
                        <div class="form-group">
                            <div class="btn-group" role="group">
                                <button type="submit" class="btn btn-success">
                                    <span class="ladda-label"><i class="la la-save"></i> {{ trans('backpack::crud.save') }}</span>
                                </button>
                                <button type="submit" name="save_and_back" value="1" class="btn btn-primary">
                                    <span class="ladda-label"><i class="la la-save"></i> {{ trans('backpack::crud.save_and_back') }}</span>
                                </button>
                            </div>
                            <a href="{{ backpack_url($crud->route) }}" class="btn btn-default">
                                <span class="ladda-label">{{ trans('backpack::crud.cancel') }}</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('after_scripts')
    <script>
        // Simple file upload handling
        document.addEventListener('DOMContentLoaded', function() {
            // Project Image Upload
            const projectImageFile = document.getElementById('project-image-file');
            if (projectImageFile) {
                projectImageFile.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        // Show preview for images
                        const preview = document.getElementById('project-image-preview');
                        if (preview) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                preview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px;" class="img-thumbnail">`;
                            };
                            reader.readAsDataURL(file);
                        }
                        
                        // Show status
                        const status = document.getElementById('project-image-status');
                        if (status) {
                            status.innerHTML = `<div class="alert alert-info">File selected: ${file.name} (${(file.size / 1024).toFixed(1)} KB)</div>`;
                        }
                    }
                });
            }
            
            // Other file uploads
            ['presentation-file', 'business-plan-file', 'financial-model-file'].forEach(function(fileId) {
                const fileInput = document.getElementById(fileId);
                if (fileInput) {
                    fileInput.addEventListener('change', function() {
                        const file = this.files[0];
                        if (file) {
                            const statusId = fileId.replace('-file', '-status');
                            const status = document.getElementById(statusId);
                            if (status) {
                                status.innerHTML = `<div class="alert alert-info">File selected: ${file.name} (${(file.size / 1024).toFixed(1)} KB)</div>`;
                            }
                        }
                    });
                }
            });
        });
    </script>
@endpush








