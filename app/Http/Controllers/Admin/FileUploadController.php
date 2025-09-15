<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadController extends Controller
{
    /**
     * Handle file upload for project images
     */
    public function uploadProjectImage(Request $request)
    {
        \Log::info('FileUploadController: uploadProjectImage called', [
            'method' => $request->method(),
            'headers' => $request->headers->all(),
            'has_file' => $request->hasFile('file'),
            'file_size' => $request->file('file') ? $request->file('file')->getSize() : 'no file'
        ]);
        
        try {
            $request->validate([
                'file' => 'required|file|mimes:jpeg,jpg,png,gif,webp|max:2048'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('FileUploadController: Validation failed', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false, 
                'message' => 'File too large. Maximum size is 2MB. Please compress your image or choose a smaller file.'
            ], 422);
        }

        if ($request->hasFile('file')) {
            try {
                $file = $request->file('file');
                $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('projects/images', $filename, 'public');
                
                if (!$path) {
                    return response()->json([
                        'success' => false, 
                        'message' => 'Failed to store file'
                    ], 500);
                }
                
                \Log::info('FileUploadController: File uploaded successfully', [
                    'path' => $path,
                    'filename' => $filename,
                    'size' => $file->getSize()
                ]);
                
                return response()->json([
                    'success' => true,
                    'path' => $path,
                    'url' => asset('storage/' . $path),
                    'filename' => $filename
                ]);
            } catch (\Exception $e) {
                \Log::error('File upload error: ' . $e->getMessage());
                return response()->json([
                    'success' => false, 
                    'message' => 'File storage failed: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded']);
    }

    /**
     * Handle file upload for presentation files
     */
    public function uploadPresentation(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,ppt,pptx,doc,docx|max:10240'
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('projects/presentations', $filename, 'public');
            
            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => asset('storage/' . $path),
                'filename' => $filename
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded']);
    }

    /**
     * Handle file upload for business plans
     */
    public function uploadBusinessPlan(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240'
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('projects/business-plans', $filename, 'public');
            
            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => asset('storage/' . $path),
                'filename' => $filename
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded']);
    }

    /**
     * Handle file upload for financial models
     */
    public function uploadFinancialModel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,pdf|max:10240'
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('projects/financial-models', $filename, 'public');
            
            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => asset('storage/' . $path),
                'filename' => $filename
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded']);
    }

    /**
     * Delete a file
     */
    public function deleteFile(Request $request)
    {
        $path = $request->input('path');
        
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'File not found']);
    }
}
