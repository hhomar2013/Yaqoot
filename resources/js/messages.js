document.addEventListener('livewire:init', () => {

    // 1. تنبيه النجاح (Success)
    Livewire.on('success', (event) => {
        // Livewire v3 بيبعت البيانات على شكل المصفوفة event[0]
        const data = event[0] || event;
        Swal.fire({
            position: "center",
            icon: "success",
            title: data.message,
            showConfirmButton: false,
            timer: 1500
        });
    });

    // 2. تنبيه الخطأ (Error)
    Livewire.on('error', (event) => {
        const data = event[0] || event;
        Swal.fire({
            position: "center",
            icon: "error",
            title: data.message,
            showConfirmButton: false,
            timer: 1500
        });
    });

    // 3. تنبيه التحذير (Warning)
    Livewire.on('warning', (event) => {
        const data = event[0] || event;
        Swal.fire({
            position: "center",
            icon: "warning",
            title: data.message,
            showConfirmButton: false,
            timer: 1500
        });
    });

    // 4. تنبيه المعلومات (Info)
    Livewire.on('info', (event) => {
        const data = event[0] || event;
        Swal.fire({
            position: "center",
            icon: "info",
            title: data.message,
            showConfirmButton: false,
            timer: 1500
        });
    });





});


function confirmDelete(id, method = 'delete') {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: "لا يمكنك التراجع بعد الحذف!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'نعم، احذف!',
        cancelButtonText: 'إلغاء',
        background: '#1e1e1e',
        color: '#ffffff',
    }).then((result) => {
        if (result.isConfirmed) {
            Livewire.dispatch(method, { id: id });
        }
    })
}

window.confirmDelete = confirmDelete;