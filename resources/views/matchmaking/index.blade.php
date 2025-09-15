<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('AI Matchmaking') }}
        </h2>
    </x-slot>
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">AI Matchmaking</h1>
                    <p class="mt-2 text-gray-600">Discover perfect matches using our intelligent algorithm</p>
                </div>
                <div class="flex space-x-4">
                    <button id="refresh-matches" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh Matches
                    </button>
                    <button id="preferences-btn" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-cog mr-2"></i>Preferences
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-red-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Matches</p>
                        <p class="text-2xl font-semibold text-gray-900" id="total-matches">{{ $statistics['total_matches'] ?? 0 }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-star text-green-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">High Quality</p>
                        <p class="text-2xl font-semibold text-gray-900" id="high-quality-matches">{{ $statistics['high_quality_matches'] ?? 0 }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-chart-line text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Avg Score</p>
                        <p class="text-2xl font-semibold text-gray-900" id="average-score">{{ number_format(($statistics['average_score'] ?? 0) * 100, 1) }}%</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-heart text-purple-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Mutual Likes</p>
                        <p class="text-2xl font-semibold text-gray-900" id="mutual-matches">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 px-6">
                    <button class="filter-tab active border-red-500 text-red-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-filter="all">
                        All Matches
                    </button>
                    <button class="filter-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-filter="new">
                        New Matches
                    </button>
                    <button class="filter-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-filter="mutual">
                        Mutual Likes
                    </button>
                    <button class="filter-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-filter="high-quality">
                        High Quality
                    </button>
                </nav>
            </div>
        </div>

        <!-- Matches Grid -->
        <div id="matches-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Matches will be loaded here -->
        </div>

        <!-- Loading State -->
        <div id="loading-state" class="text-center py-12">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
            <p class="mt-4 text-gray-600">Finding your perfect matches...</p>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="text-center py-12 hidden">
            <div class="mx-auto h-24 w-24 text-gray-400">
                <i class="fas fa-search text-6xl"></i>
            </div>
            <h3 class="mt-4 text-lg font-medium text-gray-900">No matches found</h3>
            <p class="mt-2 text-gray-500">Try adjusting your preferences or check back later for new matches.</p>
            <div class="mt-6">
                <button id="refresh-matches-empty" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                    <i class="fas fa-sync-alt mr-2"></i>Refresh Matches
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Match Card Template -->
<template id="match-card-template">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden match-card" data-score="">
        <div class="p-6">
            <!-- Profile Header -->
            <div class="flex items-center space-x-4 mb-4">
                <div class="relative">
                    <img class="h-16 w-16 rounded-full object-cover" src="" alt="Profile Picture">
                    <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-400 border-2 border-white rounded-full"></div>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 match-name"></h3>
                    <p class="text-sm text-gray-500 match-type"></p>
                    <div class="flex items-center mt-1">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="ml-2 text-sm text-gray-500">4.8</span>
                    </div>
                </div>
            </div>

            <!-- Match Score -->
            <div class="mb-4">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-gray-700">Match Score</span>
                    <span class="text-sm font-bold text-red-600 match-score-percentage"></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-red-600 h-2 rounded-full match-score-bar" style="width: 0%"></div>
                </div>
            </div>

            <!-- Match Reasons -->
            <div class="mb-4">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Why you match:</h4>
                <ul class="text-sm text-gray-600 match-reasons">
                    <!-- Reasons will be populated here -->
                </ul>
            </div>

            <!-- Profile Info -->
            <div class="mb-4">
                <div class="text-sm text-gray-600 match-bio"></div>
            </div>

            <!-- Action Buttons -->
            <div class="flex space-x-3">
                <button class="flex-1 bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition-colors like-btn">
                    <i class="fas fa-heart mr-2"></i>Like
                </button>
                <button class="flex-1 bg-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors unlike-btn hidden">
                    <i class="fas fa-heart-broken mr-2"></i>Unlike
                </button>
                <button class="bg-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors block-btn">
                    <i class="fas fa-ban"></i>
                </button>
                <button class="bg-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors chat-btn">
                    <i class="fas fa-comment"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<!-- Preferences Modal -->
<div id="preferences-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900">Matchmaking Preferences</h3>
                <button id="close-preferences" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="preferences-form">
                <div class="space-y-6">
                    <!-- Match Types -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Preferred Match Types</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="preferred_match_types[]" value="mentor" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span class="ml-2 text-sm text-gray-700">Mentors</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="preferred_match_types[]" value="investor" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span class="ml-2 text-sm text-gray-700">Investors</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="preferred_match_types[]" value="student" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span class="ml-2 text-sm text-gray-700">Students</span>
                            </label>
                        </div>
                    </div>

                    <!-- Minimum Match Score -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Match Score</label>
                        <input type="range" name="min_match_score" min="0.1" max="1.0" step="0.1" value="0.3" class="w-full">
                        <div class="flex justify-between text-xs text-gray-500 mt-1">
                            <span>10%</span>
                            <span id="min-score-display">30%</span>
                            <span>100%</span>
                        </div>
                    </div>

                    <!-- Experience Level -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Experience Level</label>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Min Years</label>
                                <input type="number" name="min_experience_years" min="0" max="50" class="w-full border border-gray-300 rounded-md px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Max Years</label>
                                <input type="number" name="max_experience_years" min="0" max="50" class="w-full border border-gray-300 rounded-md px-3 py-2">
                            </div>
                        </div>
                    </div>

                    <!-- Additional Options -->
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="only_verified_users" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                            <span class="ml-2 text-sm text-gray-700">Only show verified users</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="only_active_users" checked class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                            <span class="ml-2 text-sm text-gray-700">Only show active users</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" id="cancel-preferences" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                        Save Preferences
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</x-app-layout>

@push('scripts')
<script>
$(document).ready(function() {
    let currentMatches = [];
    let currentFilter = 'all';

    // Load initial matches
    loadMatches();

    // Filter tabs
    $('.filter-tab').on('click', function() {
        $('.filter-tab').removeClass('active border-red-500 text-red-600').addClass('border-transparent text-gray-500');
        $(this).addClass('active border-red-500 text-red-600').removeClass('border-transparent text-gray-500');
        
        currentFilter = $(this).data('filter');
        displayMatches();
    });

    // Refresh matches
    $('#refresh-matches, #refresh-matches-empty').on('click', function() {
        loadMatches();
    });

    // Preferences modal
    $('#preferences-btn').on('click', function() {
        $('#preferences-modal').removeClass('hidden');
        loadPreferences();
    });

    $('#close-preferences, #cancel-preferences').on('click', function() {
        $('#preferences-modal').addClass('hidden');
    });

    // Preferences form
    $('#preferences-form').on('submit', function(e) {
        e.preventDefault();
        savePreferences();
    });

    // Min score slider
    $('input[name="min_match_score"]').on('input', function() {
        const value = Math.round($(this).val() * 100);
        $('#min-score-display').text(value + '%');
    });

    // Like/Unlike buttons
    $(document).on('click', '.like-btn', function() {
        const matchCard = $(this).closest('.match-card');
        const matchId = matchCard.data('match-id');
        const userId = matchCard.data('user-id');
        
        likeMatch(matchId, userId, matchCard);
    });

    $(document).on('click', '.unlike-btn', function() {
        const matchCard = $(this).closest('.match-card');
        const matchId = matchCard.data('match-id');
        
        unlikeMatch(matchId, matchCard);
    });

    // Block button
    $(document).on('click', '.block-btn', function() {
        const matchCard = $(this).closest('.match-card');
        const userId = matchCard.data('user-id');
        
        if (confirm('Are you sure you want to block this user?')) {
            blockUser(userId, matchCard);
        }
    });

    // Chat button
    $(document).on('click', '.chat-btn', function() {
        const matchCard = $(this).closest('.match-card');
        const userId = matchCard.data('user-id');
        
        // Redirect to chat with this user
        window.location.href = `/chat?user=${userId}`;
    });

    function loadMatches() {
        $('#loading-state').show();
        $('#empty-state').hide();
        $('#matches-container').empty();

        $.get('/api/matchmaking/matches', { limit: 20 })
            .done(function(response) {
                if (response.success) {
                    currentMatches = response.matches;
                    displayMatches();
                    updateStatistics();
                } else {
                    showError('Failed to load matches');
                }
            })
            .fail(function() {
                showError('Error loading matches');
            })
            .always(function() {
                $('#loading-state').hide();
            });
    }

    function displayMatches() {
        $('#matches-container').empty();
        
        let filteredMatches = currentMatches;
        
        // Apply filters
        switch (currentFilter) {
            case 'new':
                filteredMatches = currentMatches.filter(match => !match.user_liked);
                break;
            case 'mutual':
                filteredMatches = currentMatches.filter(match => match.is_mutual);
                break;
            case 'high-quality':
                filteredMatches = currentMatches.filter(match => match.score >= 0.7);
                break;
        }

        if (filteredMatches.length === 0) {
            $('#empty-state').show();
            return;
        }

        filteredMatches.forEach(function(match) {
            const matchCard = createMatchCard(match);
            $('#matches-container').append(matchCard);
        });
    }

    function createMatchCard(match) {
        const template = $('#match-card-template').html();
        const $card = $(template);
        
        // Set data attributes
        $card.attr('data-match-id', match.id);
        $card.attr('data-user-id', match.user.id);
        $card.attr('data-score', match.score);
        
        // Populate content
        $card.find('.match-name').text(match.user.name);
        $card.find('.match-type').text(match.type.charAt(0).toUpperCase() + match.type.slice(1));
        $card.find('.match-score-percentage').text(Math.round(match.score * 100) + '%');
        $card.find('.match-score-bar').css('width', (match.score * 100) + '%');
        $card.find('.match-bio').text(match.profile?.bio || 'No bio available');
        
        // Set profile picture
        const profilePic = match.profile?.profile_picture || match.user.profile_photo_url || '/img/default-avatar.png';
        $card.find('img').attr('src', profilePic);
        
        // Populate reasons
        const reasonsList = $card.find('.match-reasons');
        reasonsList.empty();
        if (match.reasons && match.reasons.length > 0) {
            match.reasons.forEach(function(reason) {
                reasonsList.append(`<li class="flex items-center mb-1"><i class="fas fa-check text-green-500 mr-2"></i>${reason}</li>`);
            });
        } else {
            reasonsList.append('<li class="text-gray-400">No specific reasons available</li>');
        }
        
        // Set button states
        if (match.user_liked) {
            $card.find('.like-btn').addClass('hidden');
            $card.find('.unlike-btn').removeClass('hidden');
        }
        
        return $card;
    }

    function likeMatch(matchId, userId, matchCard) {
        $.post('/api/matchmaking/like', {
            match_id: matchId,
            user_id: userId,
            _token: $('meta[name="csrf-token"]').attr('content')
        })
        .done(function(response) {
            if (response.success) {
                matchCard.find('.like-btn').addClass('hidden');
                matchCard.find('.unlike-btn').removeClass('hidden');
                
                if (response.is_mutual) {
                    showNotification('🎉 It\'s a mutual match!', 'success');
                }
            } else {
                showError(response.message || 'Failed to like match');
            }
        })
        .fail(function() {
            showError('Error liking match');
        });
    }

    function unlikeMatch(matchId, matchCard) {
        $.post('/api/matchmaking/unlike', {
            match_id: matchId,
            _token: $('meta[name="csrf-token"]').attr('content')
        })
        .done(function(response) {
            if (response.success) {
                matchCard.find('.like-btn').removeClass('hidden');
                matchCard.find('.unlike-btn').addClass('hidden');
            } else {
                showError(response.message || 'Failed to unlike match');
            }
        })
        .fail(function() {
            showError('Error unliking match');
        });
    }

    function blockUser(userId, matchCard) {
        $.post('/api/matchmaking/block', {
            user_id: userId,
            _token: $('meta[name="csrf-token"]').attr('content')
        })
        .done(function(response) {
            if (response.success) {
                matchCard.fadeOut();
                showNotification('User blocked successfully', 'success');
            } else {
                showError(response.message || 'Failed to block user');
            }
        })
        .fail(function() {
            showError('Error blocking user');
        });
    }

    function loadPreferences() {
        // Load current preferences into the form
        // This would typically come from the backend
    }

    function savePreferences() {
        const formData = $('#preferences-form').serialize();
        
        $.post('/api/matchmaking/preferences', formData + '&_token=' + $('meta[name="csrf-token"]').attr('content'))
            .done(function(response) {
                if (response.success) {
                    $('#preferences-modal').addClass('hidden');
                    showNotification('Preferences saved successfully', 'success');
                    loadMatches(); // Reload matches with new preferences
                } else {
                    showError(response.message || 'Failed to save preferences');
                }
            })
            .fail(function() {
                showError('Error saving preferences');
            });
    }

    function updateStatistics() {
        const totalMatches = currentMatches.length;
        const highQualityMatches = currentMatches.filter(m => m.score >= 0.7).length;
        const averageScore = totalMatches > 0 ? currentMatches.reduce((sum, m) => sum + m.score, 0) / totalMatches : 0;
        const mutualMatches = currentMatches.filter(m => m.is_mutual).length;
        
        $('#total-matches').text(totalMatches);
        $('#high-quality-matches').text(highQualityMatches);
        $('#average-score').text(Math.round(averageScore * 100) + '%');
        $('#mutual-matches').text(mutualMatches);
    }

    function showNotification(message, type = 'info') {
        // Simple notification - you can enhance this with a proper notification system
        const alertClass = type === 'success' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800';
        const notification = $(`
            <div class="fixed top-4 right-4 ${alertClass} px-4 py-2 rounded-lg shadow-lg z-50">
                ${message}
            </div>
        `);
        
        $('body').append(notification);
        setTimeout(() => notification.fadeOut(), 3000);
    }

    function showError(message) {
        showNotification(message, 'error');
    }
});
</script>
@endpush
