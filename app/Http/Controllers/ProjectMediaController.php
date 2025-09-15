<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProjectMediaController extends Controller
{
    /**
     * Update project cover photo
     */
    public function updateCoverPhoto(Request $request, Project $project)
    {
        // Check if user owns this project
        if ($project->student_id !== Auth::user()->student->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            // 10 MB max; allow common formats including WEBP
            'cover_photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Delete old cover photo if exists
            if ($project->cover_photo && Storage::disk('public')->exists($project->cover_photo)) {
                Storage::disk('public')->delete($project->cover_photo);
            }

            // Store new cover photo
            $coverPhoto = $request->file('cover_photo');
            $filename = 'cover_' . time() . '_' . Str::random(10) . '.' . $coverPhoto->getClientOriginalExtension();
            $path = $coverPhoto->storeAs('projects/' . $project->id . '/cover', $filename, 'public');

            // Update project with new cover photo path
            $project->update(['cover_photo' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'Cover photo updated successfully',
                'cover_photo_url' => Storage::disk('public')->url($path)
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update cover photo: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Add project media files
     */
    public function addMedia(Request $request, Project $project)
    {
        // Check if user owns this project
        if ($project->student_id !== Auth::user()->student->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'media_files.*' => 'required|file|mimes:jpeg,png,jpg,gif,pdf,doc,docx,ppt,pptx,mp4,mov,avi|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $uploadedFiles = [];
            $mediaType = $request->input('media_type', 'images'); // images, documents, videos

            foreach ($request->file('media_files') as $file) {
                $filename = $mediaType . '_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('projects/' . $project->id . '/' . $mediaType, $filename, 'public');

                $uploadedFiles[] = [
                    'filename' => $filename,
                    'original_name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'type' => $mediaType,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'url' => Storage::disk('public')->url($path)
                ];
            }

            // Update project media fields based on type
            $this->updateProjectMedia($project, $mediaType, $uploadedFiles);

            return response()->json([
                'success' => true,
                'message' => 'Media files uploaded successfully',
                'files' => $uploadedFiles
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to upload media files: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove project media file
     */
    public function removeMedia(Request $request, Project $project)
    {
        // Check if user owns this project
        if ($project->student_id !== Auth::user()->student->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'file_path' => 'required|string',
            'media_type' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $filePath = $request->input('file_path');
            $mediaType = $request->input('media_type');

            // Delete file from storage
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            // Update project media fields
            $this->removeProjectMedia($project, $mediaType, $filePath);

            return response()->json([
                'success' => true,
                'message' => 'Media file removed successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to remove media file: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get project media files
     */
    public function getMedia(Project $project)
    {
        $media = [
            'cover_photo' => $project->cover_photo ? Storage::disk('public')->url($project->cover_photo) : null,
            'images' => $this->getProjectMediaFiles($project, 'images'),
            'documents' => $this->getProjectMediaFiles($project, 'documents'),
            'videos' => $this->getProjectMediaFiles($project, 'videos')
        ];

        return response()->json($media);
    }

    /**
     * Update project media fields
     */
    private function updateProjectMedia($project, $mediaType, $uploadedFiles)
    {
        $currentMedia = $project->{$mediaType} ?? [];
        
        if (!is_array($currentMedia)) {
            $currentMedia = [];
        }

        // Add new files to existing media
        foreach ($uploadedFiles as $file) {
            $currentMedia[] = [
                'filename' => $file['filename'],
                'original_name' => $file['original_name'],
                'path' => $file['path'],
                'type' => $file['type'],
                'size' => $file['size'],
                'mime_type' => $file['mime_type'],
                'uploaded_at' => now()
            ];
        }

        $project->update([$mediaType => $currentMedia]);
    }

    /**
     * Remove project media from fields
     */
    private function removeProjectMedia($project, $mediaType, $filePath)
    {
        $currentMedia = $project->{$mediaType} ?? [];
        
        if (!is_array($currentMedia)) {
            return;
        }

        // Remove file from media array
        $currentMedia = array_filter($currentMedia, function($media) use ($filePath) {
            return $media['path'] !== $filePath;
        });

        $project->update([$mediaType => array_values($currentMedia)]);
    }

    /**
     * Get project media files from storage
     */
    private function getProjectMediaFiles($project, $mediaType)
    {
        $mediaPath = 'projects/' . $project->id . '/' . $mediaType;
        
        if (!Storage::disk('public')->exists($mediaPath)) {
            return [];
        }

        $files = Storage::disk('public')->files($mediaPath);
        $mediaFiles = [];

        foreach ($files as $file) {
            $mediaFiles[] = [
                'filename' => basename($file),
                'path' => $file,
                'url' => Storage::disk('public')->url($file),
                'size' => Storage::disk('public')->size($file),
                'last_modified' => Storage::disk('public')->lastModified($file)
            ];
        }

        return $mediaFiles;
    }
}
