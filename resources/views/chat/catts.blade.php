<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat - FutureTech Funders</title>
<link href='https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,600,700,300' rel='stylesheet' type='text/css'>
    <link rel='stylesheet prefetch' href='https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css'>
    <link rel='stylesheet prefetch' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.2/css/font-awesome.min.css'>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: "Source Sans Pro", sans-serif;
  background: #000000;
  color: #ffffff;
    height: 100vh;
  overflow: hidden;
}

.chat-container {
  display: flex;
  height: 100vh;
  background: #000000;
}

/* Left Navigation Sidebar */
.sidebar {
  width: 280px;
  background: #1a1a1a;
  border-right: 1px solid #333333;
  display: flex;
  flex-direction: column;
}

.sidebar-header {
  padding: 20px;
  border-bottom: 1px solid #333333;
}

.sidebar-title {
  display: flex;
  align-items: center;
  font-size: 18px;
  font-weight: 600;
  color: #ffffff;
}

.sidebar-title i {
  margin-right: 10px;
  font-size: 16px;
}

.nav-menu {
  flex: 1;
  padding: 20px 0;
}

.nav-item {
  display: flex;
  align-items: center;
  padding: 12px 20px;
  color: #a0a0a0;
  text-decoration: none;
  transition: all 0.3s ease;
  border-left: 3px solid transparent;
}

.nav-item:hover {
  background: #333333;
  color: #ffffff;
}

.nav-item.active {
  background: #333333;
  color: #ffffff;
  border-left-color: #dc2626;
}

.nav-item i {
  margin-right: 12px;
  width: 16px;
  text-align: center;
}

.sidebar-footer {
  padding: 20px;
  border-top: 1px solid #333333;
}

/* Middle Chat List Panel */
.chat-list-panel {
  width: 350px;
  background: #1a1a1a;
  border-right: 1px solid #333333;
  display: flex;
  flex-direction: column;
}

.search-container {
  padding: 20px;
  border-bottom: 1px solid #333333;
}

.search-input {
  width: 100%;
  padding: 12px 16px;
  background: #333333;
  border: none;
  border-radius: 8px;
  color: #ffffff;
  font-size: 14px;
}

.search-input::placeholder {
  color: #a0a0a0;
}

.search-input:focus {
  outline: none;
  background: #000000;
}

.chat-list {
  flex: 1;
  overflow-y: auto;
}

.chat-item {
  display: flex;
  align-items: center;
  padding: 16px 20px;
  border-bottom: 1px solid #333333;
  cursor: pointer;
  transition: background 0.3s ease;
}

.chat-item:hover {
  background: #333333;
}

.chat-item.active {
  background: #333333;
}

.chat-avatar {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  margin-right: 12px;
  object-fit: cover;
}

.chat-info {
  flex: 1;
  min-width: 0;
}

.chat-name {
  font-weight: 600;
  color: #ffffff;
  margin-bottom: 4px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.chat-preview {
  font-size: 13px;
  color: #a0a0a0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.chat-meta {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  margin-left: 8px;
}

.chat-time {
  font-size: 12px;
  color: #a0a0a0;
  margin-bottom: 4px;
}

.online-indicator {
  width: 8px;
  height: 8px;
  background: #dc2626;
  border-radius: 50%;
}

/* Right Chat Panel */
.chat-panel {
  flex: 1;
  background: #000000;
  display: flex;
  flex-direction: column;
}

.chat-header {
  padding: 20px;
  border-bottom: 1px solid #333333;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.chat-header-info {
  display: flex;
  align-items: center;
}

.chat-header-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  margin-right: 12px;
}

.chat-header-details h3 {
  font-size: 16px;
  font-weight: 600;
  color: #ffffff;
  margin-bottom: 2px;
}

.chat-header-details p {
  font-size: 12px;
  color: #dc2626;
}

.chat-header-actions {
  display: flex;
  align-items: center;
}

.chat-header-actions i {
  margin-left: 16px;
  color: #a0a0a0;
  cursor: pointer;
  font-size: 18px;
}

.chat-header-actions i:hover {
  color: #ffffff;
}

.messages-container {
  flex: 1;
  padding: 20px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
}

.message {
  display: flex;
  margin-bottom: 16px;
  max-width: 70%;
}

.message.sent {
  align-self: flex-end;
  flex-direction: row-reverse;
}

.message.received {
  align-self: flex-start;
}

.message-avatar {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  margin: 0 8px;
}

.message-content {
  background: #333333;
  padding: 12px 16px;
  border-radius: 18px;
  color: #ffffff;
  position: relative;
}

.message.sent .message-content {
  background: #dc2626;
}

.message-time {
  font-size: 11px;
  color: #a0a0a0;
  margin-top: 4px;
  text-align: right;
}

.message.received .message-time {
  text-align: left;
}

.message-actions {
  position: absolute;
  top: 50%;
  right: -30px;
  transform: translateY(-50%);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.message:hover .message-actions {
  opacity: 1;
}

.message-actions i {
  color: #a0a0a0;
  cursor: pointer;
  margin-left: 8px;
}

.message-actions i:hover {
  color: #ffffff;
}

.message-input-container {
  padding: 20px;
  border-top: 1px solid #333333;
  display: flex;
  align-items: center;
}

.message-input-wrapper {
  flex: 1;
  display: flex;
  align-items: center;
  background: #333333;
  border-radius: 24px;
  padding: 8px 16px;
  margin-right: 12px;
}

.message-input {
  flex: 1;
  background: none;
  border: none;
  color: #ffffff;
  font-size: 14px;
  padding: 8px 0;
}

.message-input::placeholder {
  color: #a0a0a0;
}

.message-input:focus {
  outline: none;
}

.input-actions {
  display: flex;
  align-items: center;
  margin-left: 8px;
}

.input-actions i {
  color: #a0a0a0;
  cursor: pointer;
  margin-left: 12px;
  font-size: 16px;
}

.input-actions i:hover {
  color: #ffffff;
}

.send-button {
  width: 40px;
  height: 40px;
  background: #dc2626;
  border: none;
  border-radius: 50%;
  color: #ffffff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.3s ease;
}

.send-button:hover {
  background: #b91c1c;
}

/* Scrollbar Styling */
.chat-list::-webkit-scrollbar,
.messages-container::-webkit-scrollbar {
  width: 6px;
}

.chat-list::-webkit-scrollbar-track,
.messages-container::-webkit-scrollbar-track {
  background: #333333;
}

.chat-list::-webkit-scrollbar-thumb,
.messages-container::-webkit-scrollbar-thumb {
  background: #dc2626;
  border-radius: 3px;
}

.chat-list::-webkit-scrollbar-thumb:hover,
.messages-container::-webkit-scrollbar-thumb:hover {
  background: #b91c1c;
}

/* No conversation state */
.no-conversation {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100%;
  color: #a0a0a0;
}

.no-conversation i {
  font-size: 48px;
  margin-bottom: 16px;
  opacity: 0.5;
}

.no-conversation p {
  font-size: 16px;
}

/* Responsive Design */
@media (max-width: 768px) {
  .sidebar {
    width: 60px;
  }
  
  .sidebar .nav-item span {
    display: none;
  }
  
  .chat-list-panel {
    width: 250px;
  }
}

@media (max-width: 480px) {
  .chat-container {
    flex-direction: column;
  }
  
  .sidebar {
    width: 100%;
    height: 60px;
    flex-direction: row;
  }
  
  .nav-menu {
    flex-direction: row;
    padding: 0;
  }
  
  .chat-list-panel {
    width: 100%;
    height: 200px;
  }
  
  .chat-panel {
    height: calc(100vh - 260px);
  }
}
</style>
</head>
<body>
@auth
<div class="chat-container">
    <!-- Left Navigation Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-title">
                <i class="fa fa-ellipsis-v"></i>
                <span>Chat</span>
				</div>
                </div>
        
        <div class="nav-menu">
            <a href="#" class="nav-item" id="new-conversation">
                <i class="fa fa-plus"></i>
                <span>New conversation</span>
            </a>
            <a href="#" class="nav-item active" id="chat-nav">
                <i class="fa fa-comment"></i>
                <span>Chat</span>
            </a>
            <a href="#" class="nav-item" id="contacts-nav">
                <i class="fa fa-user"></i>
                <span>Contacts</span>
            </a>
            <a href="#" class="nav-item" id="deleted-nav">
                <i class="fa fa-trash"></i>
                <span>Deleted</span>
            </a>
            <a href="#" class="nav-item" id="favorite-nav">
                <i class="fa fa-star"></i>
                <span>Favorite</span>
            </a>
            <a href="#" class="nav-item" id="settings-nav">
                <i class="fa fa-cog"></i>
                <span>Setting</span>
            </a>
			</div>
        
        <div class="sidebar-footer">
            <a href="#" class="nav-item" id="about-nav">
                <i class="fa fa-info-circle"></i>
                <span>About us</span>
            </a>
            <a href="#" class="nav-item" id="logout-nav">
                <i class="fa fa-sign-out"></i>
                <span>Logout</span>
            </a>
		</div>
		</div>

    <!-- Middle Chat List Panel -->
    <div class="chat-list-panel">
        <div class="search-container">
            <input type="text" class="search-input" id="search-input" placeholder="Search here" />
            <i class="fa fa-search" style="position: absolute; right: 35px; top: 50%; transform: translateY(-50%); color: #a0a0a0;"></i>
			</div>
        
        <div class="chat-list" id="chat-list">
            <!-- Chat items will be loaded dynamically -->
		</div>
        </div>

    <!-- Right Chat Panel -->
    <div class="chat-panel">
        <div class="chat-header" id="chat-header" style="display: none;">
            <div class="chat-header-info">
                <img src="" alt="" class="chat-header-avatar" id="chat-header-avatar" />
                <div class="chat-header-details">
                    <h3 id="chat-header-name">Select a contact</h3>
                    <p id="chat-header-status">Offline</p>
	</div>
            </div>
            <div class="chat-header-actions">
                <i class="fa fa-bell" title="Notifications"></i>
        </div>
        </div>
        
        <div class="messages-container" id="messages-container">
            <div class="no-conversation" id="no-conversation">
                <i class="fa fa-comments"></i>
				<p>Select a contact to start chatting</p>
			</div>
            <div id="messages-list" style="display: none;">
				<!-- Messages will be loaded dynamically -->
		</div>
			</div>
        
        <div class="message-input-container" id="message-input-container" style="display: none;">
            <div class="message-input-wrapper">
                <input type="text" class="message-input" id="message-text" placeholder="Type a message..." />
                <div class="input-actions">
                    <i class="fa fa-plus" title="Add attachment"></i>
                    <i class="fa fa-smile-o" title="Emoji"></i>
                </div>
            </div>
            <button class="send-button" id="send-button">
                <i class="fa fa-paper-plane"></i>
            </button>
		</div>
	</div>
</div>
<script>
// Global variables
let currentConversationId = null;
let currentContact = null;
let conversations = [];
let refreshInterval;

// Initialize chat when document is ready
$(document).ready(function() {
    console.log('Chat page initialized');
    
    // Set CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    console.log('CSRF token set, loading conversations...');
    
    // Load user conversations on page load
    loadConversations();
    
    // Set up event listeners
    setupEventListeners();
    
    // Start auto-refresh
    startAutoRefresh();
    
    // Check if we need to auto-open a conversation
    @if(isset($targetConversation) && $targetConversation)
        console.log('Auto-opening conversation:', {{ $targetConversation->id }});
        // Wait for conversations to load, then auto-select
        setTimeout(function() {
            autoSelectConversation({{ $targetConversation->id }});
        }, 1000);
    @endif
    
    console.log('Chat initialization complete');
});

// Set up all event listeners
function setupEventListeners() {
    // Navigation menu items
    $(".nav-item").click(function(e) {
        e.preventDefault();
        $(".nav-item").removeClass("active");
        $(this).addClass("active");
        
        const navId = $(this).attr('id');
        switch(navId) {
            case 'new-conversation':
                showNewChatModal();
                break;
            case 'chat-nav':
                loadConversations();
                break;
            case 'contacts-nav':
                loadAllUsers();
                break;
            case 'logout-nav':
                if (confirm('Are you sure you want to logout?')) {
                    window.location.href = '{{ route("logout") }}';
                }
                break;
        }
    });

    // Search functionality
    $("#search-input").on('input', function() {
        const query = $(this).val().trim();
        if (query.length >= 2) {
            searchUsers(query);
        } else if (query.length === 0) {
            loadConversations(); // Show conversations when search is cleared
        }
    });

    // Send message
    $("#send-button").click(function() {
        sendMessage();
    });

    // Enter key to send message
    $("#message-text").keypress(function(e) {
        if (e.which === 13) {
            sendMessage();
            return false;
        }
    });
}

// Load all registered users
function loadAllUsers() {
    console.log('Loading all users...');
    $.ajax({
        url: '{{ route("chat.search-users") }}',
        method: 'GET',
        data: { query: '' }, // Empty query to get all users
        success: function(response) {
            console.log('Users response:', response);
            if (response.success) {
                renderAllUsers(response.users);
            } else {
                console.error('Response not successful:', response);
            }
        },
        error: function(xhr) {
            console.error('Error loading users:', xhr);
            console.error('Status:', xhr.status);
            console.error('Response:', xhr.responseText);
        }
    });
}

// Load user conversations
function loadConversations() {
    console.log('Loading conversations...');
    
    // Show loading state
    const chatList = $("#chat-list");
    chatList.empty();
    chatList.append(`
        <div style="text-align: center; padding: 20px; color: #a0a0a0;">
            <i class="fa fa-spinner fa-spin" style="font-size: 24px; margin-bottom: 10px;"></i>
            <p>Loading conversations...</p>
        </div>
    `);
    
    $.ajax({
        url: '{{ route("chat.conversations") }}',
        method: 'GET',
        timeout: 10000, // 10 second timeout
        success: function(response) {
            console.log('Conversations response:', response);
            
            if (response.success) {
                conversations = response.conversations;
                console.log('Conversations loaded:', conversations);
                
                if (conversations && conversations.length > 0) {
                    renderContacts(conversations);
                } else {
                    showNoConversationsMessage();
                }
            } else {
                console.error('Response not successful:', response);
                showErrorMessage('Failed to load conversations: ' + (response.message || 'Unknown error'));
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading conversations:', { xhr, status, error });
            
            if (status === 'timeout') {
                showErrorMessage('Request timed out. Please try again.');
            } else {
                showErrorMessage('Failed to load conversations. Please check your connection and try again.');
            }
        }
    });
}

// Show error message
function showErrorMessage(message) {
    const chatList = $("#chat-list");
    chatList.empty();
    chatList.append(`
        <div style="text-align: center; padding: 20px; color: #e74c3c;">
            <i class="fa fa-exclamation-triangle" style="font-size: 24px; margin-bottom: 10px;"></i>
            <p>${message}</p>
            <button onclick="loadConversations()" style="margin-top: 10px; padding: 8px 16px; background: #dc2626; color: white; border: none; border-radius: 4px; cursor: pointer;">Retry</button>
        </div>
    `);
}

// Show no conversations message
function showNoConversationsMessage() {
    const chatList = $("#chat-list");
    chatList.empty();
    chatList.append(`
        <div style="text-align: center; padding: 20px; color: #a0a0a0;">
            <p>No conversations yet</p>
            <p>Start a new chat to begin messaging</p>
        </div>
    `);
}

// Render all users list
function renderAllUsers(users) {
    console.log('Rendering users:', users);
    const chatList = $("#chat-list");
    chatList.empty();

    if (!users || users.length === 0) {
        console.log('No users to display');
        chatList.append(`
            <div style="text-align: center; padding: 20px; color: #a0a0a0;">
                <p>No users found</p>
            </div>
        `);
        return;
    }

    console.log(`Rendering ${users.length} users`);
    users.forEach(function(user) {
        console.log('Rendering user:', user);
        const chatItemHtml = `
            <div class="chat-item" data-user-id="${user.id}">
                <img src="https://ui-avatars.com/api/?name=${user.name}&background=random&color=fff&size=50" alt="${user.name}" class="chat-avatar" />
                <div class="chat-info">
                    <div class="chat-name">${user.name}</div>
                    <div class="chat-preview">Click to start a new conversation</div>
                    </div>
                <div class="chat-meta">
                    <div class="chat-time">Now</div>
                </div>
            </div>
        `;
        chatList.append(chatItemHtml);
    });

    // Add click event to all users
    $(".chat-item").click(function() {
        const userId = $(this).data('user-id');
        const contactName = $(this).find('.chat-name').text().split(' (')[0];
        startNewConversation(userId, contactName);
    });
}

// Render contacts list
function renderContacts(contacts) {
    console.log('Rendering contacts:', contacts);
    const chatList = $("#chat-list");
    chatList.empty();

    if (!contacts || contacts.length === 0) {
        console.log('No contacts to display');
        chatList.append(`
            <div style="text-align: center; padding: 20px; color: #a0a0a0;">
                <p>No conversations yet</p>
                <p>Start a new chat to begin messaging</p>
            </div>
        `);
        return;
    }

    console.log(`Rendering ${contacts.length} contacts`);
    contacts.forEach(function(contact, index) {
        console.log(`Rendering contact ${index}:`, contact);
        
        // Validate contact data
        if (!contact.other_user || !contact.other_user.name) {
            console.error('Invalid contact data:', contact);
            return;
        }
        
        const lastMessage = contact.last_message && contact.last_message.message ? contact.last_message.message : 'No messages yet';
        const timeAgo = contact.last_message ? formatTimeAgo(contact.last_message.created_at) : 'Now';
        const isOnline = Math.random() > 0.5; // Random online status for demo
        
        const chatItemHtml = `
            <div class="chat-item" data-conversation-id="${contact.id}" data-user-id="${contact.other_user.id}">
                <img src="https://ui-avatars.com/api/?name=${contact.other_user.name}&background=random&color=fff&size=50" alt="${contact.other_user.name}" class="chat-avatar" />
                <div class="chat-info">
                    <div class="chat-name">${contact.other_user.name}</div>
                    <div class="chat-preview">${lastMessage}</div>
                    </div>
                <div class="chat-meta">
                    <div class="chat-time">${timeAgo}</div>
                    ${isOnline ? '<div class="online-indicator"></div>' : ''}
                </div>
            </div>
        `;
        chatList.append(chatItemHtml);
    });

    // Add click event to contacts
    $(".chat-item").click(function() {
        const conversationId = $(this).data('conversation-id');
        const userId = $(this).data('user-id');
        const contactName = $(this).find('.chat-name').text().split(' (')[0];
        
        console.log('Contact clicked:', { conversationId, userId, contactName });
        selectContact(conversationId, userId, contactName);
    });
}

// Format time ago
function formatTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffInMinutes = Math.floor((now - date) / (1000 * 60));
    
    if (diffInMinutes < 1) return 'Now';
    if (diffInMinutes < 60) return `${diffInMinutes} min ago`;
    
    const diffInHours = Math.floor(diffInMinutes / 60);
    if (diffInHours < 24) return `${diffInHours} hour${diffInHours > 1 ? 's' : ''} ago`;
    
    const diffInDays = Math.floor(diffInHours / 24);
    if (diffInDays === 1) return 'Yesterday';
    if (diffInDays < 7) return `${diffInDays} days ago`;
    
    return date.toLocaleDateString();
}

// Search users
function searchUsers(query) {
    $.ajax({
        url: '{{ route("chat.search-users") }}',
        method: 'GET',
        data: { query: query },
        success: function(response) {
            if (response.success) {
                renderSearchResults(response.users);
            }
        },
        error: function(xhr) {
            console.error('Error searching users:', xhr);
        }
    });
}

// Render search results
function renderSearchResults(users) {
    const chatList = $("#chat-list");
    chatList.empty();

    users.forEach(function(user) {
        const chatItemHtml = `
            <div class="chat-item" data-user-id="${user.id}">
                <img src="https://ui-avatars.com/api/?name=${user.name}&background=random&color=fff&size=50" alt="${user.name}" class="chat-avatar" />
                <div class="chat-info">
                    <div class="chat-name">${user.name}</div>
                    <div class="chat-preview">Click to start a new conversation</div>
                    </div>
                <div class="chat-meta">
                    <div class="chat-time">Now</div>
                </div>
            </div>
        `;
        chatList.append(chatItemHtml);
    });

    // Add click event to search results
    $(".chat-item").click(function() {
        const userId = $(this).data('user-id');
        const contactName = $(this).find('.chat-name').text().split(' (')[0];
        startNewConversation(userId, contactName);
    });
}

// Select a contact and load conversation
function selectContact(conversationId, userId, contactName) {
    currentConversationId = conversationId;
    currentContact = { id: userId, name: contactName };
    
    // Update active contact
    $(".chat-item").removeClass("active");
    $(`.chat-item[data-conversation-id="${conversationId}"]`).addClass("active");
    
    // Show conversation interface
    $("#chat-header").show();
    $("#message-input-container").show();
    $("#no-conversation").hide();
    $("#messages-list").show();
    
    // Update contact profile
    $("#chat-header-avatar").attr("src", `https://ui-avatars.com/api/?name=${contactName}&background=random&color=fff&size=40`);
    $("#chat-header-name").text(contactName);
    $("#chat-header-status").text("Online");
    
    // Load messages
    loadMessages(conversationId);
    
    // Mark messages as read
    markMessagesAsRead(conversationId);
}

// Load messages for a conversation
function loadMessages(conversationId) {
    console.log('Loading messages for conversation:', conversationId);
    $.ajax({
        url: `{{ route("chat.messages", ":conversation") }}`.replace(':conversation', conversationId),
        method: 'GET',
        success: function(response) {
            console.log('Messages loaded:', response);
            if (response.success) {
                renderMessages(response.messages);
            }
        },
        error: function(xhr) {
            console.error('Error loading messages:', xhr);
            console.error('Status:', xhr.status);
            console.error('Response:', xhr.responseText);
        }
    });
}

// Render messages
function renderMessages(messages) {
    console.log('Rendering messages:', messages);
    const messagesList = $("#messages-list");
    messagesList.empty();

    if (!messages || messages.length === 0) {
        console.log('No messages to render');
        return;
    }

    console.log(`Rendering ${messages.length} messages`);
    messages.forEach(function(message) {
        console.log('Rendering message:', message);
        const isCurrentUser = message.user.id === {{ auth()->id() }};
        const messageClass = isCurrentUser ? 'sent' : 'received';
        const avatarSrc = isCurrentUser 
            ? 'https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random&color=fff&size=32'
            : `https://ui-avatars.com/api/?name=${currentContact.name}&background=random&color=fff&size=32`;
        
        const messageTime = new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        const messageHtml = `
            <div class="message ${messageClass}">
                <img src="${avatarSrc}" alt="${message.user.name}" class="message-avatar" />
                <div class="message-content">
                    ${message.message}
                    <div class="message-time">${messageTime}</div>
                </div>
                <div class="message-actions">
                    <i class="fa fa-ellipsis-v"></i>
                </div>
            </div>
        `;
        messagesList.append(messageHtml);
    });

    // Scroll to bottom
    $(".messages-container").animate({ scrollTop: $(document).height() }, "fast");
}

// Send a message
function sendMessage() {
    const messageText = $("#message-text").val().trim();
    if (!messageText || !currentConversationId) {
        return false;
    }

    console.log('Sending message:', messageText, 'to conversation:', currentConversationId);

    $.ajax({
        url: '{{ route("chat.send") }}',
        method: 'POST',
        data: {
            conversation_id: currentConversationId,
            message: messageText
        },
        success: function(response) {
            console.log('Message sent successfully:', response);
            if (response.success) {
                // Add message to UI
                const currentTime = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                const messageHtml = `
                    <div class="message sent">
                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random&color=fff&size=32" alt="{{ auth()->user()->name }}" class="message-avatar" />
                        <div class="message-content">
                            ${messageText}
                            <div class="message-time">${currentTime}</div>
                        </div>
                        <div class="message-actions">
                            <i class="fa fa-ellipsis-v"></i>
                        </div>
                    </div>
                `;
                $("#messages-list").append(messageHtml);
                
                // Clear input
                $("#message-text").val('');
                
                // Scroll to bottom
                $(".messages-container").animate({ scrollTop: $(document).height() }, "fast");
                
                // Update contact preview
                $(`.chat-item[data-conversation-id="${currentConversationId}"] .chat-preview`).text(messageText);
                
                // Reload conversations to update last message
                loadConversations();
            }
        },
        error: function(xhr) {
            console.error('Error sending message:', xhr);
            console.error('Status:', xhr.status);
            console.error('Response:', xhr.responseText);
            alert('Error sending message. Please try again.');
        }
    });
}

// Start a new conversation
function startNewConversation(userId, contactName) {
    $.ajax({
        url: '{{ route("chat.start") }}',
        method: 'POST',
        data: { user_id: userId },
        success: function(response) {
            if (response.success) {
                // Add to conversations list
                const newConversation = {
                    id: response.conversation.id,
                    other_user: {
                        id: userId,
                        name: contactName
                    },
                    last_message: null,
                    unread_count: 0
                };
                
                conversations.unshift(newConversation);
                renderContacts(conversations);
                
                // Select the new conversation
                selectContact(response.conversation.id, userId, contactName);
                
                // Clear search
                $("#search-input").val('');
            }
        },
        error: function(xhr) {
            if (xhr.status === 409) {
                // Conversation already exists, select it
                const conversationId = xhr.responseJSON.conversation_id;
                selectContact(conversationId, userId, contactName);
            } else {
                console.error('Error starting conversation:', xhr);
                alert('Error starting conversation. Please try again.');
            }
        }
    });
}

// Mark messages as read
function markMessagesAsRead(conversationId) {
    $.ajax({
        url: '{{ route("chat.read") }}',
        method: 'POST',
        data: { conversation_id: conversationId },
        success: function(response) {
            if (response.success) {
                // Update unread count in UI
                $(`.chat-item[data-conversation-id="${conversationId}"] .online-indicator`).remove();
            }
        },
        error: function(xhr) {
            console.error('Error marking messages as read:', xhr);
        }
    });
}



// Show new chat modal
function showNewChatModal() {
    $("#search-input").val('');
    $("#search-input").focus();
    loadAllUsers(); // Show all users when starting new chat
}

// Start auto-refresh
function startAutoRefresh() {
    refreshInterval = setInterval(function() {
        if (currentConversationId) {
            loadMessages(currentConversationId);
        }
        // Only refresh conversations if we're not showing all users and not in error state
        if ($("#search-input").val().trim() === '' && conversations.length > 0) {
            loadConversations();
        }
    }, 10000); // Refresh every 10 seconds to reduce server load
}

// Stop auto-refresh
function stopAutoRefresh() {
    if (refreshInterval) {
        clearInterval(refreshInterval);
    }
}

// Auto-select a conversation by ID
function autoSelectConversation(conversationId) {
    console.log('Auto-selecting conversation:', conversationId);
    
    // Find the conversation in the loaded conversations
    const conversation = conversations.find(conv => conv.id === conversationId);
    
    if (conversation) {
        console.log('Found conversation:', conversation);
        selectContact(conversationId, conversation.other_user.id, conversation.other_user.name);
    } else {
        console.log('Conversation not found in loaded conversations, trying to load messages directly');
        // If conversation not found in list, try to load it directly
        loadMessages(conversationId);
        
        // Show the chat interface
        $("#chat-header").show();
        $("#message-input-container").show();
        $("#no-conversation").hide();
        $("#messages-list").show();
        
        // Set current conversation
        currentConversationId = conversationId;
    }
}

// Clean up on page unload
$(window).on('beforeunload', function() {
    stopAutoRefresh();
});
</script>
@else
<div style="text-align: center; padding: 100px; font-family: Arial, sans-serif;">
    <h2>Authentication Required</h2>
    <p>Please <a href="{{ route('login') }}">login</a> to access the chat interface.</p>
</div>
@endauth
</body></html>