<!-- popup.php -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
<?php if (isset($_GET['success']) && $_GET['success'] == 1) { ?>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: 'Your action was completed successfully.',
        timer: 2000,
        showConfirmButton: false
    });
<?php } elseif (isset($_GET['error']) && $_GET['error'] == 1) { ?>
    Swal.fire({
        icon: 'error',
        title: 'Oops!',
        text: 'Something went wrong. Please try again.',
        showConfirmButton: true
    });
<?php } elseif (isset($_GET['warning']) && $_GET['warning'] == 1) { ?>
    Swal.fire({
        icon: 'warning',
        title: 'Warning!',
        text: 'Please check your input carefully.',
        timer: 2500,
        showConfirmButton: false
    });
<?php } ?>
</script>
