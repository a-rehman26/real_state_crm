function showAlert(response) {
    switch (response) {
        case 'success':
            Swal.fire({
                icon: 'success',
                title: 'Message Sent!',
                text: 'Thank you! We’ll contact you soon.',
                timer: 2000,
                showConfirmButton: false
            });
            break;
        case 'empty':
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Please fill all fields!'
            });
            break;
        case 'invalid_email':
            Swal.fire({
                icon: 'error',
                title: 'Invalid Email',
                text: 'Please enter a valid email address.'
            });
            break;
        case 'db_error':
            Swal.fire({
                icon: 'error',
                title: 'Database Error',
                text: 'Something went wrong. Try again later.'
            });
            break;
    }
}
