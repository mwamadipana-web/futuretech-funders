// Admin File Upload Handler
document.addEventListener('DOMContentLoaded', function() {
    // Project Image Upload
    const projectImageFile = document.getElementById('project-image-file');
    if (projectImageFile) {
        projectImageFile.addEventListener('change', function() {
            uploadFile(this.files[0], 'project-image', 'project_images');
        });
    }

    // Presentation File Upload
    const presentationFile = document.getElementById('presentation-file');
    if (presentationFile) {
        presentationFile.addEventListener('change', function() {
            uploadFile(this.files[0], 'presentation', 'presentation_file');
        });
    }

    // Business Plan Upload
    const businessPlanFile = document.getElementById('business-plan-file');
    if (businessPlanFile) {
        businessPlanFile.addEventListener('change', function() {
            uploadFile(this.files[0], 'business-plan', 'business_plan');
        });
    }

    // Financial Model Upload
    const financialModelFile = document.getElementById('financial-model-file');
    if (financialModelFile) {
        financialModelFile.addEventListener('change', function() {
            uploadFile(this.files[0], 'financial-model', 'financial_model');
        });
    }
});

function uploadFile(file, type, fieldName) {
    if (!file) return;
    
    console.log('Starting upload for:', type);
    console.log('File details:', {
        name: file.name,
        size: file.size,
        type: file.type
    });

    const formData = new FormData();
    formData.append('file', file);
    
    // Debug FormData contents
    console.log('FormData contents:');
    for (let [key, value] of formData.entries()) {
        console.log(key, value);
    }

    // Show loading status
    const statusElement = document.getElementById(`${type.replace('-', '-')}-status`);
    if (statusElement) {
        statusElement.innerHTML = '<div class="alert alert-info">Uploading...</div>';
    }

    // Determine upload endpoint
    let endpoint;
    switch (type) {
        case 'project-image':
            endpoint = 'upload/project-image';
            break;
        case 'presentation':
            endpoint = 'upload/presentation';
            break;
        case 'business-plan':
            endpoint = 'upload/business-plan';
            break;
        case 'financial-model':
            endpoint = 'upload/financial-model';
            break;
        default:
            return;
    }

    // Get CSRF token from global variable or fallback to form input
    let csrfToken = window.csrfToken || '';
    if (!csrfToken) {
        // Fallback: try to get from form input
        const csrfInput = document.querySelector('input[name="_token"]');
        if (csrfInput) {
            csrfToken = csrfInput.value;
        }
    }
    
    console.log('CSRF Token:', csrfToken);
    console.log('Uploading to endpoint:', endpoint);
    
    if (!csrfToken) {
        console.error('No CSRF token found!');
        if (statusElement) {
            statusElement.innerHTML = '<div class="alert alert-danger">Security token missing. Please refresh the page and try again.</div>';
        }
        return;
    }
    
    // Upload file
    fetch(endpoint, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            // Update hidden field with file path
            const hiddenField = document.querySelector(`input[name="${fieldName}"]`);
            if (hiddenField) {
                hiddenField.value = data.path;
            }

            // Show success status
            if (statusElement) {
                statusElement.innerHTML = `<div class="alert alert-success">File uploaded successfully: ${data.filename}</div>`;
            }

            // Show preview for images
            if (type === 'project-image') {
                const previewElement = document.getElementById('project-image-preview');
                if (previewElement) {
                    previewElement.innerHTML = `<img src="${data.url}" alt="Preview" style="max-width: 200px; max-height: 200px;" class="img-thumbnail">`;
                }
            }
        } else {
            // Show error status
            if (statusElement) {
                statusElement.innerHTML = `<div class="alert alert-danger">Upload failed: ${data.message}</div>`;
            }
        }
    })
    .catch(error => {
        console.error('Upload error:', error);
        if (statusElement) {
            statusElement.innerHTML = '<div class="alert alert-danger">Upload failed. Please try again.</div>';
        }
    });
}

// Function to delete files
function deleteFile(filePath, type) {
    if (!confirm('Are you sure you want to delete this file?')) return;

    // Get CSRF token from global variable or fallback to form input
    let csrfToken = window.csrfToken || '';
    if (!csrfToken) {
        // Fallback: try to get from form input
        const csrfInput = document.querySelector('input[name="_token"]');
        if (csrfInput) {
            csrfToken = csrfInput.value;
        }
    }
    
    fetch('upload/delete', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ path: filePath })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Clear hidden field
            const hiddenField = document.querySelector(`input[name="${type}"]`);
            if (hiddenField) {
                hiddenField.value = '';
            }

            // Clear preview/status
            const statusElement = document.getElementById(`${type.replace('_', '-')}-status`);
            if (statusElement) {
                statusElement.innerHTML = '<div class="alert alert-info">File deleted successfully</div>';
            }

            if (type === 'project_images') {
                const previewElement = document.getElementById('project-image-preview');
                if (previewElement) {
                    previewElement.innerHTML = '';
                }
            }
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
    });
}
