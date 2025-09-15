<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    /**
     * Display the chat interface
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Get user's conversations
        $conversations = $this->getUserConversations($user);
        
        // Check if we need to start/open a conversation with a specific user
        $targetUserId = $request->query('user');
        $targetConversation = null;
        
        if ($targetUserId) {
            // Find existing conversation with this user
            $targetConversation = Conversation::where(function($query) use ($user, $targetUserId) {
                $query->where('user1_id', $user->id)
                      ->where('user2_id', $targetUserId);
            })->orWhere(function($query) use ($user, $targetUserId) {
                $query->where('user1_id', $targetUserId)
                      ->where('user2_id', $user->id);
            })->first();
            
            // If no conversation exists, create one
            if (!$targetConversation) {
                $targetConversation = Conversation::create([
                    'user1_id' => $user->id,
                    'user2_id' => $targetUserId,
                    'last_message_at' => now()
                ]);
            }
        }
        
        // Add debugging to see what users exist
        $totalUsers = User::count();
        $otherUsers = User::where('id', '!=', $user->id)->count();
        
        \Log::info('Chat index loaded', [
            'current_user_id' => $user->id,
            'target_user_id' => $targetUserId,
            'target_conversation_id' => $targetConversation ? $targetConversation->id : null,
            'total_users' => $totalUsers,
            'other_users' => $otherUsers
        ]);
        
        return view('chat.catts', compact('conversations', 'targetConversation'));
    }

    /**
     * Get conversations for a specific user
     */
    public function getConversations()
    {
        $user = Auth::user();
        $conversations = $this->getUserConversations($user);
        
        return response()->json([
            'success' => true,
            'conversations' => $conversations
        ]);
    }

    /**
     * Get messages for a specific conversation
     */
    public function getMessages(Request $request, $conversation)
    {
        $user = Auth::user();
        $conversationId = $conversation;

        // Check if user is part of this conversation
        $conversation = Conversation::where('id', $conversationId)
            ->where(function($query) use ($user) {
                $query->where('user1_id', $user->id)
                      ->orWhere('user2_id', $user->id);
            })
            ->first();

        if (!$conversation) {
            return response()->json([
                'success' => false,
                'message' => 'Conversation not found or access denied'
            ], 404);
        }

        $messages = Message::where('conversation_id', $conversationId)
            ->with('user:id,name')
            ->orderBy('created_at', 'asc')
            ->get();

        // Add debugging
        \Log::info('Messages loaded', [
            'conversation_id' => $conversationId,
            'user_id' => $user->id,
            'message_count' => $messages->count(),
            'messages' => $messages->toArray()
        ]);

        return response()->json([
            'success' => true,
            'messages' => $messages,
            'conversation' => $conversation
        ]);
    }

    /**
     * Send a new message
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|integer|exists:conversations,id',
            'message' => 'required|string|max:1000'
        ]);

        $user = Auth::user();
        $conversationId = $request->conversation_id;
        $messageText = $request->message;

        // Check if user is part of this conversation
        $conversation = Conversation::where('id', $conversationId)
            ->where(function($query) use ($user) {
                $query->where('user1_id', $user->id)
                      ->orWhere('user2_id', $user->id);
            })
            ->first();

        if (!$conversation) {
            return response()->json([
                'success' => false,
                'message' => 'Conversation not found or access denied'
            ], 404);
        }

        // Create the message
        $message = Message::create([
            'conversation_id' => $conversationId,
            'user_id' => $user->id,
            'message' => $messageText,
            'read_at' => null
        ]);

        // Update conversation last_message_at
        $conversation->update([
            'last_message_at' => now()
        ]);

        // Add debugging
        \Log::info('Message sent', [
            'conversation_id' => $conversationId,
            'user_id' => $user->id,
            'message' => $messageText,
            'message_id' => $message->id
        ]);

        // Mark other user's messages as unread (this is correct - new messages should be unread)
        // No need to change anything here

        return response()->json([
            'success' => true,
            'message' => $message->load('user:id,name')
        ]);
    }

    /**
     * Start a new conversation
     */
    public function startConversation(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);

        $user = Auth::user();
        $otherUserId = $request->user_id;

        // Prevent self-conversation
        if ($user->id === $otherUserId) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot start conversation with yourself'
            ], 400);
        }

        // Check if conversation already exists
        $existingConversation = Conversation::where(function($query) use ($user, $otherUserId) {
            $query->where('user1_id', $user->id)
                  ->where('user2_id', $otherUserId);
        })->orWhere(function($query) use ($user, $otherUserId) {
            $query->where('user1_id', $otherUserId)
                  ->where('user2_id', $user->id);
        })->first();

        if ($existingConversation) {
            return response()->json([
                'success' => false,
                'message' => 'Conversation already exists',
                'conversation_id' => $existingConversation->id
            ], 409);
        }

        // Create new conversation
        $conversation = Conversation::create([
            'user1_id' => $user->id,
            'user2_id' => $otherUserId,
            'last_message_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'conversation' => $conversation,
            'message' => 'Conversation started successfully'
        ]);
    }

    /**
     * Mark messages as read
     */
    public function markAsRead(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|integer|exists:conversations,id'
        ]);

        $user = Auth::user();
        $conversationId = $request->conversation_id;

        // Mark messages as read
        Message::where('conversation_id', $conversationId)
            ->where('user_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Messages marked as read'
        ]);
    }

    /**
     * Search for users to start conversations with
     */
    public function searchUsers(Request $request)
    {
        $request->validate([
            'query' => 'nullable|string|max:50'
        ]);

        $user = Auth::user();
        $query = $request->query('query'); // Use query() method to get the query parameter

        // Add debugging
        \Log::info('SearchUsers called', [
            'user_id' => $user->id,
            'query' => $query,
            'total_users' => User::count()
        ]);

        $usersQuery = User::where('id', '!=', $user->id);

        // If query is provided and not empty, apply search filters
        if (!empty($query)) {
            $usersQuery->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            });
        }

        $users = $usersQuery->select('id', 'name', 'email')
            ->orderBy('name', 'asc')
            ->limit(50) // Increased limit for showing all users
            ->get();

        // Add debugging
        \Log::info('Users found', [
            'count' => $users->count(),
            'users' => $users->toArray()
        ]);

        return response()->json([
            'success' => true,
            'users' => $users
        ]);
    }

    /**
     * Test method to check database connection and users
     */
    public function testUsers()
    {
        try {
            $user = Auth::user();
            $totalUsers = User::count();
            $otherUsers = User::where('id', '!=', $user->id)->get(['id', 'name', 'email']);
            
            return response()->json([
                'success' => true,
                'current_user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ],
                'total_users' => $totalUsers,
                'other_users' => $otherUsers,
                'database_connection' => 'working'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'database_connection' => 'failed'
            ], 500);
        }
    }

    /**
     * Get unread message count for current user
     */
    public function getUnreadCount()
    {
        $user = Auth::user();
        
        $unreadCount = Message::whereHas('conversation', function($query) use ($user) {
            $query->where('user1_id', $user->id)
                  ->orWhere('user2_id', $user->id);
        })
        ->where('user_id', '!=', $user->id)
        ->whereNull('read_at')
        ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount
        ]);
    }

    /**
     * Helper method to get user conversations with last message
     */
    private function getUserConversations($user)
    {
        return Conversation::where('user1_id', $user->id)
            ->orWhere('user2_id', $user->id)
            ->with(['user1:id,name', 'user2:id,name'])
            ->withCount(['messages as unread_count' => function($query) use ($user) {
                $query->where('user_id', '!=', $user->id)
                      ->whereNull('read_at');
            }])
            ->with(['messages' => function($query) {
                $query->select('id', 'conversation_id', 'message', 'created_at')
                      ->orderBy('created_at', 'desc');
            }])
            ->orderBy('last_message_at', 'desc')
            ->get()
            ->map(function($conversation) use ($user) {
                // Determine the other user in the conversation
                $otherUser = $conversation->user1_id === $user->id 
                    ? $conversation->user2 
                    : $conversation->user1;

                return [
                    'id' => $conversation->id,
                    'other_user' => [
                        'id' => $otherUser->id,
                        'name' => $otherUser->name,
                        'avatar' => strtoupper(substr($otherUser->name, 0, 2))
                    ],
                    'last_message' => $conversation->messages->first() ? [
                        'message' => $conversation->messages->first()->message,
                        'time' => $conversation->messages->first()->created_at->diffForHumans()
                    ] : null,
                    'unread_count' => $conversation->unread_count,
                    'last_message_at' => $conversation->last_message_at
                ];
            });
    }
}
