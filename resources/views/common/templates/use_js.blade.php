<script>
function useTo(data) {
    var item = $(data).attr('data-id');
    swal.fire({
        title: "Are you sure?",
        text: "Use this proposal",
        icon: "info",
        showCloseButton: true,
        showCancelButton: true,
        confirmButtonText: 'Create',
    }).then((result) => {
        if (result.value == true) {
            $('#proposal-duplicate-form').find('input[name="id"]').val(item);
            $('#addModal').modal('show');
        }
    });
}
</script>
