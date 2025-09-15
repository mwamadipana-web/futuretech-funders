<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    /**
     * Store a newly created comment.
     */
    public function store(Request $request, Project $project)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string|max:1000',
            'role' => 'nullable|string|max:100',
            'company' => 'nullable|string|max:200',
            'parent_id' => 'nullable|exists:comments,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $comment = Comment::create([
            'project_id' => $project->id,
            'user_id' => Auth::id(),
            'content' => $request->content,
            'role' => $request->role,
            'company' => $request->company,
            'parent_id' => $request->parent_id,
            'is_approved' => true // Auto-approve for now, can be changed to false for moderation
        ]);

        // Load the user and student relationships for the response
        $comment->load('user.student');

        return response()->json([
            'success' => true,
            'message' => 'Comment posted successfully!',
            'comment' => $comment
        ]);
    }

    /**
     * Get comments for a specific project.
     */
    public function getProjectComments(Project $project)
    {
        $comments = $project->comments()->with('user.student', 'replies.user.student')->get();

        return response()->json([
            'success' => true,
            'comments' => $comments
        ]);
    }

    /**
     * Delete a comment (only by the comment author or project owner).
     */
    public function destroy(Comment $comment)
    {
        // Check if user can delete this comment
        if (Auth::id() !== $comment->user_id && Auth::id() !== $comment->project->student->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this comment.'
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted successfully!'
        ]);
    }

    /**
     * Reply to a comment.
     */
    public function reply(Request $request, Comment $comment)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string|max:1000',
            'role' => 'nullable|string|max:100',
            'company' => 'nullable|string|max:200',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $reply = Comment::create([
            'project_id' => $comment->project_id,
            'user_id' => Auth::id(),
            'content' => $request->content,
            'role' => $request->role,
            'company' => $request->company,
            'parent_id' => $comment->id,
            'is_approved' => true
        ]);

        $reply->load('user.student');

        return response()->json([
            'success' => true,
            'message' => 'Reply posted successfully!',
            'reply' => $reply
        ]);
    }
}
