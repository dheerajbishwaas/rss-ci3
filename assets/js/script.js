
$(document).ready(function () {

    // ==========================================
    // 1. Assign Platform Modal Logic
    // ==========================================

    // Open Modal
    $(document).on('click', '.edit-post', function () {
        var id = $(this).data('id');
        var title = $(this).data('title');

        $('#modalTitle').text('Assign Platforms: ' + title);
        $('#currentPostId').val(id);
        $('#assignModal').show();

        // Fetch platforms
        $.ajax({
            url: BASE_URL + 'posts/assign/' + id,
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    $('#platformCheckboxes').html(response.html);
                } else {
                    alert('Error loading platforms');
                }
            },
            error: function () {
                alert('Failed to load platforms');
            }
        });
    });

    // Close Modal
    $(document).on('click', '.close-modal', function () {
        $('#assignModal').hide();
        $('#platformCheckboxes').empty();
        $('#currentPostId').val('');
    });

    // Save Assignment
    $('#assignForm').on('submit', function (e) {
        e.preventDefault();
        var id = $('#currentPostId').val();
        var formData = $(this).serialize();

        $.ajax({
            url: BASE_URL + 'posts/saveAssignment/' + id,
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    alert(response.message);
                    $('#assignModal').hide();
                    location.reload();
                } else {
                    alert(response.message || 'Update failed');
                }
            },
            error: function () {
                alert('Update failed');
            }
        });
    });


    // ==========================================
    // 2. Sortable Logic
    // ==========================================
    var el = document.getElementById('posts-table'); // SortableJS works best with raw DOM element
    if (el) {
        Sortable.create(el, {
            animation: 150,
            onEnd: function (evt) {
                var order = [];

                // Using jQuery to iterate rows for consistency, though native is fine too
                $('#posts-table tr').each(function (index) {
                    // Global priority calculation (requires startOffset to be defined in view)
                    // If startOffset is not defined, default to 0
                    var currentStartOffset = (typeof startOffset !== 'undefined') ? startOffset : 0;
                    var globalPriority = currentStartOffset + index + 1;

                    var $tr = $(this);
                    var id = $tr.data('id');

                    order.push({
                        id: id,
                        priority: globalPriority
                    });

                    $tr.find('.priority').text(globalPriority);
                });

                // Send AJAX
                $.ajax({
                    url: BASE_URL + 'posts/reorder',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ order: order }),
                    success: function (data) {
                        if (data.status !== 'success') {
                            alert('Priority update failed!');
                        }
                    },
                    error: function () {
                        alert('Priority update failed!');
                    }
                });
            }
        });
    }

    // ==========================================
    // 3. Delete Post Logic
    // ==========================================
    $(document).on('click', '.delete-post', function (e) {
        e.preventDefault();
        if (!confirm('Are you sure to delete this post?')) return;

        var id = $(this).data('id');
        var $loader = $('#loader');

        $loader.show();

        $.ajax({
            url: BASE_URL + 'posts/delete',
            method: 'POST',
            data: { id: id },
            dataType: 'json', // Expected response format
            success: function (data) {
                $loader.hide();
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert('Delete failed!');
                }
            },
            error: function () {
                $loader.hide();
                alert('Something went wrong!');
            }
        });
    });

});
