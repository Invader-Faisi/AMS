
function setApprovalData(taskId, taskTitle, studentName) {
    document.getElementById('dialog-task-title').textContent = taskTitle;
    document.getElementById('dialog-student-name').textContent = studentName;
    document.getElementById('approval-form').action = `/tasks/${taskId}`;
}

    let editor;

    // Initialize CKEditor
    ClassicEditor.create(document.querySelector('#editor'), {
    toolbar: [
    'heading', '|',
    'bold', 'italic', 'underline', 'strikethrough', '|',
    'fontSize', 'fontColor', 'fontBackgroundColor', '|',
    'alignment', '|',
    'bulletedList', 'numberedList', 'todoList', '|',
    'indent', 'outdent', '|',
    'link', 'imageUpload', 'insertTable', 'mediaEmbed', '|',
    'blockQuote', 'codeBlock', 'horizontalLine', '|',
    'undo', 'redo', '|',
    'sourceEditing'
    ],
    heading: {
    options: [
{ model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
{ model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
{ model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
{ model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
    ]
},
    image: {
    toolbar: [
    'imageTextAlternative',
    'imageStyle:inline',
    'imageStyle:block',
    'imageStyle:side'
    ]
},
    table: {
    contentToolbar: [
    'tableColumn',
    'tableRow',
    'mergeTableCells',
    'tableCellProperties',
    'tableProperties'
    ]
},
    placeholder: 'Enter detailed task instructions here... Include objectives, requirements, resources, and submission guidelines.'
})
    .then(newEditor => {
    editor = newEditor;

    // Update preview on change
    editor.model.document.on('change:data', () => {
    updatePreview();
});

    // Initial preview
    updatePreview();
})
    .catch(error => {
    console.error(error);
});

    // Live Preview Update
    function updatePreview() {
    const preview = document.getElementById('preview');
    const content = editor.getData();

    if (content.trim() === '') {
    preview.innerHTML = '<span class="text-gray-400 italic">Task description preview will appear here...</span>';
} else {
    preview.innerHTML = content;
}
}

    // Clear Form
    function clearForm() {
    if (confirm('Are you sure you want to clear all fields?')) {
    document.getElementById('taskForm').reset();
    editor.setData('');
    updatePreview();
}
}

    // Form Validation
    document.getElementById('taskForm').addEventListener('submit', function(e) {
    const content = editor.getData().trim();

    if (content === '') {
    e.preventDefault();
    alert('Please enter task description.');
    editor.editing.view.focus();
    return false;
}

    // Sync editor content to textarea
    document.querySelector('#editor').value = content;
});

    // Student Search Enhancement (Optional - if using Select2)
    document.addEventListener('DOMContentLoaded', function() {
    const studentSelect = document.getElementById('assigned_to');

    // Simple search filter for dropdown
    studentSelect.addEventListener('focus', function() {
    this.size = 6;
});

    studentSelect.addEventListener('blur', function() {
    this.size = 1;
});
});
