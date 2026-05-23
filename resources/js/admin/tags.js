// Admin tags JS: remove success messages, init datatable, fade validation errors
document.addEventListener("DOMContentLoaded", function () {

    const successBox = document.getElementById("successMessage");
    if (successBox) {
        setTimeout(() => {
            successBox.style.transition = "opacity 0.5s ease";
            successBox.style.opacity = 0;
            setTimeout(() => successBox.remove(), 500);
        }, 3000);
    }

    setTimeout(() => {
        document.querySelectorAll(".text-rose-600").forEach((el) => {
            el.style.transition = "opacity 0.5s ease";
            el.style.opacity = 0;
            setTimeout(() => el.remove(), 500);
        });
    }, 3000);
    // TOM SELECT
    const tagSelect = document.querySelector("#tags");

    if (tagSelect && typeof TomSelect !== "undefined") {
        new TomSelect(tagSelect, {
            plugins: ["remove_button"],
            placeholder: "Select tags...",
            create: false,
        });
    }
});

export default function tagModal() {
    return {
        showModal: false,
        isEdit: false,
        name: "",
        formAction: "",
        modalTitle: "",

        openCreateModal() {
            this.resetModal();
            this.showModal = true;
            this.isEdit = false;
            this.name = "";
            this.formAction = "/admin/tags";
            this.modalTitle = "Add Tag";
        },

        openEditModal(id, name) {
            this.resetModal();
            this.isEdit = true;
            this.name = name;
            this.formAction = `/admin/tags/${id}`;
            this.modalTitle = "Edit Tag";
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
        },

        resetModal() {
            this.showModal = false;
            this.isEdit = false;
            this.name = "";
        },
    };
}
