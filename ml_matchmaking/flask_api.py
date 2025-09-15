from flask import Flask, request, jsonify
import json
import math
from ml_models import MLMatchmakingModel
from database import DatabaseManager
from config import FLASK_CONFIG

app = Flask(__name__)

# Initialize ML model
ml_model = MLMatchmakingModel()
db_manager = DatabaseManager()

def clean_nan_values(obj):
    """Recursively clean NaN values from data structures"""
    if isinstance(obj, dict):
        return {k: clean_nan_values(v) for k, v in obj.items()}
    elif isinstance(obj, list):
        return [clean_nan_values(item) for item in obj]
    elif isinstance(obj, float) and math.isnan(obj):
        return None
    else:
        return obj

@app.route('/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    return jsonify({
        'status': 'healthy',
        'ml_model_trained': ml_model.is_trained
    })

@app.route('/train', methods=['POST'])
def train_model():
    """Train the ML model"""
    try:
        ml_model.train_models()
        return jsonify({
            'status': 'success',
            'message': 'Model trained successfully',
            'is_trained': ml_model.is_trained
        })
    except Exception as e:
        return jsonify({
            'status': 'error',
            'message': str(e)
        }), 500

@app.route('/matches/<int:user_id>', methods=['GET'])
def get_matches(user_id):
    """Get matches for a specific user"""
    try:
        limit = request.args.get('limit', 10, type=int)
        
        # Try to load models if not already loaded
        if not ml_model.is_trained:
            ml_model.load_models()
        
        # Get matches using ML
        matches = ml_model.get_matches_for_user(user_id, limit)
        
        # Get user details for matches
        users_df = db_manager.get_users_data()
        
        result_matches = []
        for match in matches:
            user_data = users_df[users_df['user_id'] == match['user_id']].iloc[0]
            
            result_matches.append({
                'user_id': match['user_id'],
                'name': user_data['name'],
                'email': user_data['email'],
                'user_type': match['user_type'],
                'score': round(match['score'], 4),
                'profile': {
                    'bio': user_data['bio'],
                    'field_of_study': user_data['field_of_study'],
                    'university': user_data['university'],
                    'company_name': user_data.get('mentor_company') or user_data.get('investor_company'),
                    'job_title': user_data.get('mentor_title') or user_data.get('investor_title'),
                    'skills': user_data['skills'],
                    'interests': user_data['interests'],
                    'areas_of_expertise': user_data['areas_of_expertise'],
                    'industry_experience': user_data['industry_experience'],
                    'investment_focus': user_data['investment_focus'],
                    'investment_preferences': user_data['investment_preferences'],
                    'years_of_experience': user_data['years_of_experience'],
                    'total_investments': user_data['total_investments'],
                    'average_rating': user_data['average_rating']
                }
            })
        
        # Clean NaN values before returning
        cleaned_matches = clean_nan_values(result_matches)
        
        return jsonify({
            'status': 'success',
            'matches': cleaned_matches,
            'total_matches': len(cleaned_matches)
        })
        
    except Exception as e:
        return jsonify({
            'status': 'error',
            'message': str(e)
        }), 500

@app.route('/predict', methods=['POST'])
def predict_match():
    """Predict match score between two users"""
    try:
        data = request.get_json()
        user1_id = data.get('user1_id')
        user2_id = data.get('user2_id')
        
        if not user1_id or not user2_id:
            return jsonify({
                'status': 'error',
                'message': 'user1_id and user2_id are required'
            }), 400
        
        # Get user data
        users_df = db_manager.get_users_data()
        user_features_df = ml_model.feature_engineer.create_user_features(users_df)
        user_features_df['user_id'] = users_df['user_id'].values
        
        # Get user features
        user1_features = user_features_df[user_features_df['user_id'] == user1_id]
        user2_features = user_features_df[user_features_df['user_id'] == user2_id]
        
        if len(user1_features) == 0 or len(user2_features) == 0:
            return jsonify({
                'status': 'error',
                'message': 'One or both users not found'
            }), 404
        
        # Predict match score
        score = ml_model.predict_match_score(
            user1_features.iloc[0], 
            user2_features.iloc[0]
        )
        
        return jsonify({
            'status': 'success',
            'user1_id': user1_id,
            'user2_id': user2_id,
            'match_score': round(score, 4)
        })
        
    except Exception as e:
        return jsonify({
            'status': 'error',
            'message': str(e)
        }), 500

@app.route('/stats', methods=['GET'])
def get_stats():
    """Get ML model statistics"""
    try:
        users_df = db_manager.get_users_data()
        matches_df = db_manager.get_matches_data()
        
        stats = {
            'total_users': len(users_df),
            'total_matches': len(matches_df),
            'users_by_type': users_df['user_type'].value_counts().to_dict(),
            'average_match_score': matches_df['match_score'].mean() if len(matches_df) > 0 else 0,
            'ml_model_trained': ml_model.is_trained
        }
        
        return jsonify({
            'status': 'success',
            'stats': stats
        })
        
    except Exception as e:
        return jsonify({
            'status': 'error',
            'message': str(e)
        }), 500

if __name__ == '__main__':
    # Try to load existing models
    ml_model.load_models()
    
    print("Starting ML Matchmaking API...")
    print(f"ML Model Trained: {ml_model.is_trained}")
    
    app.run(
        host=FLASK_CONFIG['host'],
        port=FLASK_CONFIG['port'],
        debug=FLASK_CONFIG['debug']
    )
