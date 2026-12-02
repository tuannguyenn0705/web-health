@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
    .ql-toolbar.ql-snow {
        position: sticky;
        top: 0;
        z-index: 30;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        border-top-left-radius: 0.875rem;
        border-top-right-radius: 0.875rem;
        border: 1px solid #DFEAE2;
        background: #F7F9F7;
        padding: 8px 12px;
    }
    .ql-toolbar.ql-snow .ql-formats {
        display: inline-flex !important;
        align-items: center;
        gap: 3px;
        margin-right: 0 !important;
        padding-right: 7px;
        border-right: 1px solid #DFEAE2;
    }
    .ql-toolbar.ql-snow .ql-formats:last-child { border-right: none; padding-right: 0; }
    .ql-container.ql-snow {
        border-bottom-left-radius: 0.875rem;
        border-bottom-right-radius: 0.875rem;
        border-color: #DFEAE2;
        font-family: inherit;
        font-size: 0.95rem;
        background-color: #FFFFFF;
    }
    .ql-editor {
        min-height: 420px;
        line-height: 1.75;
        color: #2D3B36;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
@include('admin.posts._quill_table_helper')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toolbarOptions = [
        [{ 'header': [1, 2, 3, 4, false] }, { 'size': ['small', false, 'large', 'huge'] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'align': [] }, { 'list': 'ordered'}, { 'list': 'bullet' }, { 'indent': '-1'}, { 'indent': '+1' }],
        ['link', 'image', 'table', 'blockquote', 'code-block'],
        ['clean']
    ];

    const quill = new Quill('#quillEditorContainer', {
        theme: 'snow',
        placeholder: 'Compose clinical synthesis, protocol steps, and comparison tables...',
        modules: {
            table: true,
            toolbar: {
                container: toolbarOptions,
                handlers: {
                    image: handleImageUploadTrigger,
                    table: function() {}
                }
            }
        }
    });

    const contentInput = document.getElementById('content_input');
    const statusBadge = document.getElementById('uploadStatusBadge');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    initQuillTableSupport(quill, contentInput);

    if (contentInput.value) {
        quill.clipboard.dangerouslyPasteHTML(contentInput.value, 'silent');
    }

    quill.on('text-change', function() {
        contentInput.value = quill.root.innerHTML;
    });

    async function uploadAndInsertFile(file) {
        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file.');
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            alert('Image exceeds the 5MB limit.');
            return;
        }

        statusBadge.classList.remove('hidden');
        const formData = new FormData();
        formData.append('image', file);

        try {
            const response = await fetch("{{ route('admin.posts.upload-image', [], false) }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();
            statusBadge.classList.add('hidden');

            if (data.success && data.url) {
                const range = quill.getSelection(true) || { index: quill.getLength() };
                quill.insertEmbed(range.index, 'image', data.url);
                quill.setSelection(range.index + 1);
                contentInput.value = quill.root.innerHTML;
            } else {
                alert('Image upload failed: ' + (data.message || 'Unable to store image.'));
            }
        } catch (error) {
            statusBadge.classList.add('hidden');
            alert('Network error while uploading image.');
        }
    }

    function handleImageUploadTrigger() {
        const fileInput = document.createElement('input');
        fileInput.setAttribute('type', 'file');
        fileInput.setAttribute('accept', 'image/jpeg,image/png,image/jpg,image/webp,image/gif');
        fileInput.click();
        fileInput.onchange = () => {
            if (fileInput.files[0]) uploadAndInsertFile(fileInput.files[0]);
        };
    }

    quill.root.addEventListener('paste', function (e) {
        const clipboardData = e.clipboardData || window.clipboardData;
        if (clipboardData && clipboardData.files && clipboardData.files.length > 0) {
            const file = clipboardData.files[0];
            if (file.type.startsWith('image/')) {
                e.preventDefault();
                uploadAndInsertFile(file);
            }
        }
    });

    const form = document.querySelector('form[data-quill-form]');
    if (form) {
        form.addEventListener('submit', function (e) {
            const rawText = quill.getText().trim();
            const hasImages = quill.root.querySelector('img') !== null;
            if (!rawText && !hasImages) {
                contentInput.value = '';
                alert('Please enter article body content before saving.');
                e.preventDefault();
                return false;
            }
            contentInput.value = quill.root.innerHTML;
        });
    }
});
</script>
@endpush
