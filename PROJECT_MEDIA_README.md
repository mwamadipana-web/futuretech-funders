# Project Media Management Feature

## Overview
This feature allows project owners to manage their project's cover photo and media files through a custom Laravel controller, bypassing the issues with the existing project controller's image upload functionality.

## Features

### 1. Cover Photo Management
- Update project cover photo
- Automatic deletion of old cover photo
- File validation (JPG, PNG, GIF, max 2MB)
- Recommended size: 1200x600px

### 2. Media Files Management
- Upload multiple media files by category:
  - **Images**: JPG, PNG, GIF (max 2MB each)
  - **Documents**: PDF, DOC, DOCX, PPT, PPTX (max 10MB each)
  - **Videos**: MP4, MOV, AVI (max 10MB each)
- View uploaded files with previews
- Delete individual files
- Organized display by media type

## Technical Implementation

### Controller
- **File**: `app/Http/Controllers/ProjectMediaController.php`
- **Methods**:
  - `updateCoverPhoto()` - Update project cover photo
  - `addMedia()` - Add new media files
  - `removeMedia()` - Remove media files
  - `getMedia()` - Retrieve project media

### Routes
```php
Route::prefix('projects/{project}/media')->group(function () {
    Route::post('/cover-photo', [ProjectMediaController::class, 'updateCoverPhoto']);
    Route::post('/add', [ProjectMediaController::class, 'addMedia']);
    Route::delete('/remove', [ProjectMediaController::class, 'removeMedia']);
    Route::get('/', [ProjectMediaController::class, 'getMedia']);
});
```

### Database Changes
- Added `cover_photo` field to projects table
- Added `images`, `documents`, `videos` JSON fields to projects table
- All fields are nullable

### Frontend Integration
- Added to `resources/views/student-projcts/show.blade.php`
- Only visible to project owners
- AJAX-based file uploads
- Real-time updates without page refresh

## Usage

### For Project Owners
1. Navigate to your project's show page
2. Scroll down to "Project Media Management" section
3. **Update Cover Photo**:
   - Click "Choose File" and select an image
   - Click "Update Cover Photo"
4. **Add Media Files**:
   - Select media type (Images/Documents/Videos)
   - Choose one or more files
   - Click "Add Media Files"
5. **Manage Files**:
   - View uploaded files with previews
   - Click "View" to open/download files
   - Click "Delete" to remove files

### File Storage
- Files are stored in `storage/app/public/projects/{project_id}/`
- Organized by type: `cover/`, `images/`, `documents/`, `videos/`
- Accessible via `/storage/` URL path

## Security Features
- Only project owners can manage their project's media
- File type validation
- File size limits
- CSRF protection
- Proper file path sanitization

## Error Handling
- Validation errors are displayed to users
- File upload failures are handled gracefully
- User-friendly error messages

## Browser Compatibility
- Modern browsers with JavaScript enabled
- File API support for drag & drop (future enhancement)
- Responsive design for mobile devices

## Future Enhancements
- Drag & drop file uploads
- Image resizing and optimization
- Bulk file operations
- Media file search and filtering
- Integration with external storage (AWS S3, etc.)
