@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">{{ $page->name }}</h5>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.cms-builder.pages.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Pages
                </a>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.cms-builder.pages.update-data', $page->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @foreach($page->sections->sortBy('order') as $section)
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0">{{ $section->section_name }}</h5>
            <span class="badge bg-{{ $section->section_type === 'form' ? 'primary' : 'secondary' }}">
                {{ ucfirst($section->section_type) }} Section
            </span>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($section->fields as $field)
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ $field->field_name }}</label>

                        @php
                            $readonly = $section->section_type === 'form' ? 'readonly disabled' : '';
                        @endphp

                        @if($field->field_type === 'input')
                        <input type="text"
                               class="form-control"
                               name="fields[{{ $field->id }}]"
                               value="{{ $field->fieldData->value ?? '' }}"
                               placeholder="Enter {{ $field->field_name }}" {{ $readonly }}>

                        @elseif($field->field_type === 'textarea')
                        <textarea class="form-control summernote"
                                  rows="5"
                                  name="fields[{{ $field->id }}]"
                                  placeholder="Enter {{ $field->field_name }}" {{ $readonly }}>{{ $field->fieldData->value ?? '' }}</textarea>

                        @elseif($field->field_type === 'image')
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <input type="file"
                                       class="form-control"
                                       name="fields[{{ $field->id }}]"
                                       accept="image/*" {{ $readonly }}>
                            </div>
                            @if($field->getFirstMediaUrl('page-images'))
                            <div class="col-md-6">
                                <div class="current-image">
                                    <small class="text-muted d-block mb-1">Current Image:</small>
                                    <img src="{{ $field->getFirstMediaUrl('page-images') }}"
                                         alt="{{ $field->field_name }}"
                                         class="img-thumbnail"
                                         style="max-height: 100px;">
                                </div>
                            </div>
                            @elseif($field->fieldData && $field->fieldData->value)
                            <div class="col-md-6">
                                <div class="current-image">
                                    <small class="text-muted d-block mb-1">Current Image:</small>
                                    <img src="{{ $field->fieldData->value }}"
                                         alt="{{ $field->field_name }}"
                                         class="img-thumbnail"
                                         style="max-height: 100px;">
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        @if($field->is_multiple)
                        <small class="text-info mt-1 d-block">
                            <i class="fas fa-info-circle"></i> This field supports multiple values
                        </small>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endforeach

    <div class="card mt-4">
        <div class="card-body">
            <div class="row justify-content-between align-items-center">
                <div class="col-md">
                    <h5 class="mb-2 mb-md-0">Update Page Content</h5>
                </div>
                <div class="col-auto">
                    <button type="reset" class="btn btn-secondary me-2" id="reset">Reset</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Content
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection
@push('custom-script')
<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 200,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onInit: function() {
                },
                onChange: function(contents, $editable) {
                    $(this).val(contents);
                }
            }
        });

        $('#page-form').on('submit', function() {
            $('.summernote').each(function() {
                $(this).val($(this).summernote('code'));
            });
        });

        $(document).on('click', '#reset', function(){
            Swal.fire({
                title: 'Are you sure?',
                text: "All unsaved changes will be lost!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, reset it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.reload();
                }
            });
        });
    });
</script>
@endpush
