<script src="sweetalert2.min.js"></script>
<link rel="stylesheet" href="sweetalert2.min.css">



@if(session('massage'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('massage') }}"
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: "{{ session('error') }}"
    });
</script>
@endif

@if(session('warning'))
<script>
    Swal.fire({
        icon: 'warning',
        title: 'Warning',
        text: "{{ session('warning') }}"
    });
</script>
@endif

@if(session('info'))
<script>
    Swal.fire({
        icon: 'info',
        title: 'Info',
        text: "{{ session('info') }}"
    });
</script>
@endif

@if($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        text: "{{ $errors->first() }}"
    });
</script>
@endif