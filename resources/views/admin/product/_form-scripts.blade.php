<script type="text/javascript">
    $('#state_id').change(function() {
        var state_id = $(this).val();
        if (state_id != 0) {
            $.ajax({
                url: "{{ route('product-get-city') }}",
                type: "GET",
                data: { 'state_id': state_id },
                success: function(response) {
                    $('#city_id').html('<option value="0">Select City</option>');
                    $.each(response, function(key, val) {
                        $('#city_id').append('<option value="' + val.city_id + '">' + val.city_name + '</option>');
                    });
                }
            });
        } else {
            $('#city_id').html('<option value="0">Select City</option>');
        }
    });

    $('#category_id').change(function() {
        var category_id = $(this).val();
        if (category_id != 0) {
            $.ajax({
                url: "{{ route('product-get-subcategory') }}",
                type: "GET",
                data: { 'category_id': category_id },
                success: function(response) {
                    $('#subcategory_id').html('<option value="0">Select Sub Category</option>');
                    $.each(response, function(key, val) {
                        $('#subcategory_id').append('<option value="' + val.category_id + '">' + val.category_title + '</option>');
                    });
                }
            });
        } else {
            $('#subcategory_id').html('<option value="0">Select Sub Category</option>');
        }
    });

    // Debounced slug generator (auto-generates on create, or via button / when empty on edit)
    var slugTimer = null;
    var isEditMode = {{ !empty($isEdit) ? 'true' : 'false' }};

    function fetchProductSlug(title) {
        if (!title || !title.trim()) return;
        $.ajax({
            url: "{{ route('product-create-slug') }}",
            type: "GET",
            data: { 'product_title': title },
            success: function(response) {
                if (response.slug) {
                    $('#product_slug').val(response.slug);
                }
            }
        });
    }

    $('#product_title').on('input', function() {
        if (isEditMode && $('#product_slug').val().trim() !== '') {
            return;
        }
        var title = $(this).val();
        clearTimeout(slugTimer);
        slugTimer = setTimeout(function() {
            fetchProductSlug(title);
        }, 350);
    });

    $('#regenerateSlugBtn').on('click', function() {
        var $btn = $(this);
        var title = $('#product_title').val();
        if (!title || !title.trim()) {
            adminToast('Please enter a product title first.', 'warning');
            $('#product_title').focus();
            return;
        }
        $btn.prop('disabled', true);
        $.ajax({
            url: "{{ route('product-create-slug') }}",
            type: "GET",
            data: { 'product_title': title },
            success: function(response) {
                if (response.slug) {
                    $('#product_slug').val(response.slug).removeClass('is-invalid');
                    $('#msg_product_slug').html('');
                    adminToast('Slug regenerated from title.');
                }
            },
            complete: function() {
                $btn.prop('disabled', false);
            }
        });
    });

    $('#productFrm').submit(function(e) {
        e.preventDefault();
        for (var instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        var $btn = $(this).find('button[type="submit"]');
        var origText = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');
        $('#loading-wrapper').fadeIn(150);

        let formData = new FormData(this);
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').html('');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                $('#loading-wrapper').fadeOut(150);
                window.location.href = res.redirect_url;
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(origText);
                $('#loading-wrapper').fadeOut(150);
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(key, val) {
                        $('#' + key).addClass('is-invalid');
                        $('#msg_' + key).html(val[0]);
                    });
                    adminToast('Please fix the highlighted validation errors.', 'error');
                } else {
                    adminToast('An error occurred while saving the product.', 'error');
                }
            }
        });
    });

    // Dropzone image upload with 10 MB strict limit & reliable removal
    Dropzone.autoDiscover = false;
    let productImagesDz = new Dropzone("#product-images-upload", {
        url: "{{ route('product-image-upload') }}",
        maxFiles: 20,
        maxFilesize: 10,
        acceptedFiles: ".jpg,.jpeg,.png,.webp",
        addRemoveLinks: true,
        dictRemoveFile: "Remove",
        dictFileTooBig: "File exceeds 10 MB limit (@{{filesize}}MB). Please upload images under 10 MB.",
        dictInvalidFileType: "Invalid format. Only JPG, JPEG, PNG, and WEBP images are allowed.",
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        init: function() {
            var myDropzone = this;

            this.on("addedfile", function(file) {
                if (file.size > 10 * 1024 * 1024) {
                    $('#product-images-upload').addClass("is-invalid");
                    $("#msg_product_images").html('<small class="text-danger">File "' + file.name + '" exceeds the maximum 10 MB limit.</small>');
                }
            });

            this.on("success", function(file, response) {
                var filename = response && response.filename ? response.filename : null;
                if (filename) {
                    file.serverFilename = filename;
                    $(file.previewElement).attr('data-filename', filename);
                    var safeId = 'img_' + filename.replace(/[^a-zA-Z0-9]/g, "");
                    if ($('#' + safeId).length === 0) {
                        $('#product-images-container').append('<input type="hidden" name="product_images[]" value="' + filename + '" id="' + safeId + '">');
                    }
                    $('#product-images-upload').removeClass("is-invalid");
                    $("#msg_product_images").empty();
                }
            });

            this.on("error", function(file, message, xhr) {
                var errorText = typeof message === "string" ? message : (message && message.message ? message.message : "Upload failed.");
                if (xhr && xhr.responseText) {
                    try {
                        var res = JSON.parse(xhr.responseText);
                        errorText = res.message || (res.errors && res.errors.file ? res.errors.file[0] : errorText);
                    } catch (e) {}
                }
                $(file.previewElement).find('.dz-error-message span').text(errorText);
                $('#product-images-upload').addClass("is-invalid");
                $("#msg_product_images").html('<small class="text-danger">' + errorText + '</small>');
            });

            this.on("removedfile", function(file) {
                var filename = file.serverFilename || $(file.previewElement).attr('data-filename');
                if (filename) {
                    $('#product-images-container input[value="' + filename + '"]').remove();
                    $('#img_' + filename.replace(/[^a-zA-Z0-9]/g, "")).remove();
                    $.post("{{ route('product-image-delete') }}", {
                        filename: filename,
                        _token: "{{ csrf_token() }}"
                    });
                }
                if (myDropzone.getRejectedFiles().length === 0) {
                    $('#product-images-upload').removeClass("is-invalid");
                    $("#msg_product_images").empty();
                }
            });
        }
    });

    function deleteExistingImage(pimageId) {
        Swal.fire({
            title: 'Delete this image?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Yes, Delete'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.post("{{ route('product-image-delete') }}", {
                    pimage_id: pimageId,
                    _token: "{{ csrf_token() }}"
                }, function(res) {
                    if (res.success) {
                        $('#pimage_' + pimageId).remove();
                        adminToast('Image removed successfully.');
                    }
                });
            }
        });
    }
</script>
