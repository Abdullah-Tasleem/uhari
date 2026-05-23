import Swal from 'sweetalert2';

document.addEventListener('DOMContentLoaded', () => {

    const statusButtons = document.querySelectorAll('.change-blog-status');

    statusButtons.forEach(button => {

        button.addEventListener('click', function () {

            const form = this.closest('form');

            const currentStatus = this.dataset.status;

            let nextStatus = '';
            let titleText = '';
            let confirmButtonText = '';

            if (currentStatus === 'published') {

                nextStatus = 'draft';
                titleText = 'Do you want to draft this blog?';
                confirmButtonText = 'Yes, Draft it';

            } else {

                nextStatus = 'published';
                titleText = 'Do you want to publish this blog?';
                confirmButtonText = 'Yes, Publish it';
            }

            Swal.fire({
                title: titleText,
                text: "You can change it again later.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#223C51',
                cancelButtonColor: '#d33',
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Cancel',
                borderRadius: '16px'
            }).then((result) => {

                if (result.isConfirmed) {

                    form.submit();
                }

            });

        });

    });

});