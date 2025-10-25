@extends('admin.layouts.app')
@section('content')

    @include('admin.layouts.partials.topbar')
    <div class="card mb-3">
        <div class="card-body">
            <div class="row flex-between-center">
                <div class="col-md">
                    <h5 class="mb-2 mb-md-0">Add a page</h5>
                </div>
                <div class="col-auto">
                    <button class="btn btn-link text-secondary p-0 me-3 fw-medium" role="button">Discard</button>
                    <button class="btn btn-primary" role="button">Add page</button>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.cms-builder.pages.store') }}" method="POST">
        @csrf
        <div class="row g-0">
            <div class="col-lg-8 pe-lg-2">
                <div class="card mb-3 mb-lg-0">
                    <div class="card-header">
                        <h5 class="mb-0">Page Sections</h5>
                    </div>
                    <div class="card-body bg-body-tertiary">
                        <div class="accordion" id="accordionExample"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 ps-lg-2">
                <div class="sticky-sidebar">
                    <div class="card mb-3">
                        <div class="card-header bg-body-tertiary">
                            <h6 class="mb-0">Page Settings</h6>
                        </div>
                        <div class="card-body">
                            <div class="row gx-2">
                                <div class="col-12 mb-3">
                                    <label for="page-name" class="form-label">Page Name</label>
                                    <input type="text" class="form-control form-control-sm" id="page-name"
                                           name="page[name]"
                                           placeholder="Enter Page Name">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-header bg-body-tertiary">
                            <h6 class="mb-0">Section Settings <span id="update-section-name"></span></h6>
                        </div>
                        <div class="card-body">
                            <input type="hidden" id="update-section-id">
                            <div class="row gx-2">
                                <div class="col-12 mb-3">
                                    <label for="section-name" class="form-label">Section Name</label>
                                    <input type="text" class="form-control form-control-sm" id="section-name"
                                           placeholder="Enter Section Name">
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="section-order" class="form-label">Section Order</label>
                                <input type="number" class="form-control form-control-sm" id="section-order"
                                       placeholder="Enter Section Order">
                            </div>
                            <div class="col-12 text-end">
                                <button class="btn btn-success btn-sm mt-3" id="add-section" type="button">Add Section
                                </button>
                                <button class="btn btn-success btn-sm mt-3" id="update-section" style="display: none"
                                        type="button">Update Section
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-header bg-body-tertiary">
                            <h6 class="mb-0">Field Settings</h6>
                        </div>
                        <div class="card-body">
                            <div class="col-12 mb-3">
                                <label for="field-name" class="form-label">Field Name</label>
                                <input type="text" class="form-control form-control-sm" id="field-name"
                                       placeholder="Field Name">
                            </div>
                            <div class="col-12 mb-3">
                                <label for="field-type" class="form-label">Select Field Type</label>
                                <select class="form-select" id="field-type">
                                    <option value="input">Input Text</option>
                                    <option value="image">Image</option>
                                    <option value="textarea">Textarea</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-check form-switch mb-0 lh-1">
                                    <input class="form-check-input" type="checkbox" id="field-multiple">
                                    <label class="form-check-label mb-0" for="field-multiple">Multiple values
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="card mt-3">
            <div class="card-body">
                <div class="row justify-content-between align-items-center">
                    <div class="col-md">
                        <h5 class="mb-2 mb-md-0">You're almost done!</h5>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-link text-secondary p-0 me-3 fw-medium" role="button">Discard</button>
                        <button class="btn btn-primary" type="submit">Save Page</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

@endsection

@push('custom-script')
    <script>
        $(document).ready(function () {
            let sectionCount = 0;

            // Add Section Button
            $('#add-section').on('click', function () {
                const pageName = $('#page-name').val();
                const sectionName = $('#section-name').val();
                const sectionOrder = $('#section-order').val();

                // Validate Section Info
                if (!pageName || !sectionName || !sectionOrder) {
                    alert('Please fill in all section details before adding.');
                    return;
                }

                // Increment section count for unique IDs
                sectionCount++;

                // Create new section container
                const sectionAccordionId = `section-${sectionCount}`;
                const sectionAccordion = `
                                <div class="accordion-item mb-2" id="${sectionAccordionId}">
                                    <h2 class="accordion-header const-accordion" id="heading-${sectionAccordionId}">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#${sectionAccordionId}-collapse" aria-expanded="true" aria-controls="${sectionAccordionId}-collapse">
                                            ${sectionName} - Order: ${sectionOrder}
                                        </button>
                                        <div class="btn-group ms-2">
                                            <button class="btn btn-warning btn-sm" type="button" onclick="editSection('${sectionAccordionId}')">Edit</button>
                                            <button class="btn btn-danger btn-sm" type="button" onclick="removeSection('${sectionAccordionId}')">Remove</button>
                                        </div>
                                    </h2>
                                    <div class="accordion-collapse collapse" id="${sectionAccordionId}-collapse" aria-labelledby="heading-${sectionAccordionId}"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <input type="hidden" name="section[${sectionAccordionId}][data][id]" class="const-section-id" value="${sectionAccordionId}">
                                            <input type="hidden" name="section[${sectionAccordionId}][data][name]" class="const-section-name" value="${sectionName}">
                                            <input type="hidden" name="section[${sectionAccordionId}][data][order]" class="const-section-order" value="${sectionOrder}">
                                            <div class="row gx-2" id="fields-container-${sectionAccordionId}"></div>
                                            <button class="btn btn-secondary btn-sm mt-2" type="button"
                                                onclick="addFieldToSection('${sectionAccordionId}')">Add Field to Section</button>
                                        </div>
                                    </div>
                                </div>`;

                // Append section accordion to the main accordion container
                $('#accordionExample').append(sectionAccordion);

                // Clear Section Inputs
                $('#section-name').val('');
                $('#section-order').val('');
            });

            // Add Field to Section
            window.addFieldToSection = function (sectionId) {
                const fieldName = $('#field-name').val();
                const fieldType = $('#field-type').val();
                const fieldMultiple = $('#field-multiple').val();

                if (!fieldName || !fieldType) {
                    alert('Please provide both field name and type.');
                    return;
                }

                // Generate field HTML based on selected field type
                const fieldHTML = generateFieldHTML(sectionId, fieldType, fieldName, fieldMultiple);
                const fieldsContainer = $(`#fields-container-${sectionId}`);

                // Create a new field item
                const fieldItem = `
                        <div class="col-12 mb-3">
                            <label class="form-label" for="${fieldName}">${fieldName}</label>
                            ${fieldHTML}
                            <button type="button" class="btn btn-link text-danger btn-sm" onclick="removeField(this)">Remove Field</button>
                        </div>`;

                // Append new field to section
                fieldsContainer.append(fieldItem);

                // Clear field inputs
                $('#field-name').val('');
                $('#field-type').val('input');
            };

            // Field HTML Generator
            function generateFieldHTML(sectionId, fieldType, fieldName, fieldMultiple) {
                switch (fieldType) {
                    case 'input':
                        return `<input type="hidden" value="${fieldMultiple}" name="section[${sectionId}][fields][is_multiple][]">
                                <input class="form-control form-control-sm" type="text" id="${fieldName}" placeholder="${fieldName}" name="section[${sectionId}][fields][input][]">`;
                    case 'image':
                        return `<input type="hidden" value="${fieldMultiple}" name="section[${sectionId}][fields][is_multiple][]">
                                <input class="form-control form-control-sm" type="file" id="${fieldName}" name="section[${sectionId}][fields][image][]">`;
                    case 'textarea':
                        return `<input type="hidden" value="${fieldMultiple}" name="section[${sectionId}][fields][is_multiple][]">
                                <textarea class="form-control form-control-sm" id="${fieldName}" rows="3" placeholder="${fieldName}" name="section[${sectionId}][field][textarea][]"></textarea>`;
                    default:
                        return '';
                }
            }

            // Remove Field
            window.removeField = function (button) {
                $(button).closest('.col-12').remove();
            };

            // Edit Section
            window.editSection = function (sectionId) {
                const sectionName = $('.const-section-name').val()
                const sectionOrder = $('.const-section-order').val()

                $('#section-name').val(sectionName)
                $('#section-order').val(sectionOrder)

                $('#update-section-id').val(sectionId)
                $('#update-section-name').val(sectionName)

                $('#add-section').hide()
                $('#update-section').show()
            };

            // Remove Section
            window.removeSection = function (sectionId) {
                $(`#${sectionId}`).remove();
            };

            $(document).on('click', '#update-section', function () {
                const sectionNameUpdated = $('#section-name').val()
                const sectionOrderUpdated = $('#section-order').val()
                const sectionId = $('#update-section-id').val()

                let const_section_name = $(`#${sectionId}`).find('.const-section-name').val(sectionNameUpdated)
                let const_section_order = $(`#${sectionId}`).find('.const-section-order').val(sectionOrderUpdated)

                $(`#heading-${sectionId} .accordion-button`).text(`${sectionNameUpdated} - Order: ${sectionOrderUpdated}`);

                $('#update-section-id').val('')
                $('#update-section-name').val('')

                const_section_name.val('')
                const_section_order.val('')

                $('#add-section').show()
                $('#update-section').hide()
            })
        });


    </script>
@endpush
