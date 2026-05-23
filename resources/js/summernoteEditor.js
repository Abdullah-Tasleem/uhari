// resources/js/summernoteEditor.js

export default function summernoteEditor(initialContent = '') {
    return {
        init() {
            $('#summernote').summernote({
                placeholder: 'Enter blog content...',
                tabsize: 2,
                height: 320,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'hr']],
                    ['view', ['codeview', 'help']],
                ],
                callbacks: {
                    onChange(contents) {
                        $('#summernote').val(contents);
                    }
                }
            });

            // For edit mode (if needed later)
            if (initialContent) {
                $('#summernote').summernote('code', initialContent);
            }
        },

        destroy() {
            if ($('#summernote').summernote('codeview.isActivated')) {
                $('#summernote').summernote('codeview.deactivate');
            }
            $('#summernote').summernote('destroy');
        }
    }
}