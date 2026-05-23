document.addEventListener('DOMContentLoaded', function () {

    const successBox = document.getElementById('successMessage');
    if (successBox) {
        setTimeout(() => {
            successBox.style.transition = 'opacity 0.5s ease';
            successBox.style.opacity = 0;
            setTimeout(() => successBox.remove(), 500);
        }, 3000);
    }

    setTimeout(() => {
        document.querySelectorAll('.text-rose-600').forEach(el => {
            el.style.transition = 'opacity 0.5s ease';
            el.style.opacity = 0;
            setTimeout(() => el.remove(), 500);
        });
    }, 3000);

});

export default function categoryModal() {
    return {
        showModal: false,
        isEdit:    false,
        name:      '',
        parentId:  '',
        formAction:'',
        modalTitle:'',

        openCreateModal() {
            this.resetModal();
            this.isEdit     = false;
            this.name       = '';
            this.parentId   = '';        
            this.formAction = '/admin/categories';
            this.modalTitle = 'Add Category';
            this.showModal  = true;
        },

        openEditModal(id, name, parentId) {
            this.resetModal();
            this.isEdit     = true;
            this.name       = name;
            this.parentId   = (parentId !== null && parentId !== undefined)
                                ? String(parentId)
                                : '';
            this.formAction = `/admin/categories/${id}`;
            this.modalTitle = 'Edit Category';
            this.showModal  = true;
        },

        closeModal() {
            this.showModal = false;
        },

        resetModal() {
            this.showModal  = false;
            this.isEdit     = false;
            this.name       = '';
            this.parentId   = '';
        },
    };
}