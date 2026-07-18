<script>
    document.addEventListener('DOMContentLoaded', function() {
        $wire.on('success', (event) => {

            Swal.fire({
                position: "center",
                icon: "success",
                title: event.message,
                showConfirmButton: false,
                timer: 1500
            });
        }); //success


        $wire.on('error', (event) => {

            Swal.fire({
                position: "center",
                icon: "error",
                title: event.message,
                showConfirmButton: false,
                timer: 1500
            });
        }); //error



        $wire.on('warning', (event) => {
            Swal.fire({
                position: "center",
                icon: "warning",
                title: event.message,
                showConfirmButton: false,
                timer: 1500
            });
        }); //warning


        $wire.on('info', (event) => {
            Swal.fire({
                position: "center",
                icon: "info",
                title: event.message,
                showConfirmButton: false,
                timer: 1500
            });
        }); //info
    });
</script>
