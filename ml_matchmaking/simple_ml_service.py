from flask import Flask, request, jsonify
import json
import pymysql
from dotenv import load_dotenv
import os
import math

load_dotenv()

app = Flask(__name__)

# Database configuration
DB_CONFIG = {
    'host': os.getenv('DB_HOST', 'localhost'),
    'port': int(os.getenv('DB_PORT', 3306)),
    'user': os.getenv('DB_USERNAME', 'root'),
    'password': os.getenv('DB_PASSWORD', ''),
    'database': os.getenv('DB_DATABASE', 'futuretech_funderss'),
    'charset': 'utf8mb4'
}

class SimpleMLService:
    def __init__(self):
        self.is_trained = True  # Simple algorithm doesn't need training
        
    def get_connection(self):
        """Get database connection"""
        return pymysql.connect(**DB_CONFIG)
    
    def get_users_data(self):
        """Get all users with their profiles"""
        conn = self.get_connection()
        cursor = conn.cursor(pymysql.cursors.DictCursor)
        
        query = """
        SELECT 
            u.id as user_id,
            u.name,
            u.email,
            u.user_type,
            s.first_name,
            s.last_name,
            s.field_of_study,
            s.university,
            s.bio,
            s.skills,
            s.interests,
            m.company_name as mentor_company,
            m.job_title as mentor_title,
            m.areas_of_expertise,
            m.industry_experience,
            m.years_of_experience,
            i.company_name as investor_company,
            i.job_title as investor_title,
            i.investment_focus,
            i.investment_preferences,
            i.investment_stage,
            i.total_investments,
            i.average_rating
        FROM users u
        LEFT JOIN students s ON u.id = s.user_id
        LEFT JOIN mentors m ON u.id = m.user_id
        LEFT JOIN investors i ON u.id = i.user_id
        WHERE u.email_verified_at IS NOT NULL
        """
        
        cursor.execute(query)
        users = cursor.fetchall()
        cursor.close()
        conn.close()
        
        return users
    
    def calculate_similarity(self, user1, user2):
        """Calculate similarity between two users using simple algorithms"""
        score = 0.0
        factors = 0
        
        # User type compatibility (40% weight)
        type_compatibility = self.get_type_compatibility(user1['user_type'], user2['user_type'])
        score += type_compatibility * 0.4
        factors += 1
        
        # Skills similarity (30% weight)
        skills_similarity = self.calculate_skills_similarity(user1, user2)
        score += skills_similarity * 0.3
        factors += 1
        
        # Interests similarity (20% weight)
        interests_similarity = self.calculate_interests_similarity(user1, user2)
        score += interests_similarity * 0.2
        factors += 1
        
        # Experience similarity (10% weight)
        experience_similarity = self.calculate_experience_similarity(user1, user2)
        score += experience_similarity * 0.1
        factors += 1
        
        return score / factors if factors > 0 else 0.0
    
    def get_type_compatibility(self, type1, type2):
        """Get compatibility score between user types"""
        compatibility_matrix = {
            ('student', 'mentor'): 0.9,
            ('student', 'investor'): 0.8,
            ('mentor', 'investor'): 0.7,
            ('mentor', 'student'): 0.9,
            ('investor', 'student'): 0.8,
            ('investor', 'mentor'): 0.7,
            ('student', 'student'): 0.3,
            ('mentor', 'mentor'): 0.2,
            ('investor', 'investor'): 0.1
        }
        
        types = tuple(sorted([type1, type2]))
        return compatibility_matrix.get(types, 0.0)
    
    def calculate_skills_similarity(self, user1, user2):
        """Calculate skills similarity using Jaccard similarity"""
        skills1 = self.parse_json_field(user1.get('skills') or user1.get('areas_of_expertise') or user1.get('investment_preferences'))
        skills2 = self.parse_json_field(user2.get('skills') or user2.get('areas_of_expertise') or user2.get('investment_preferences'))
        
        if not skills1 or not skills2:
            return 0.0
        
        set1 = set(skills1)
        set2 = set(skills2)
        
        intersection = len(set1.intersection(set2))
        union = len(set1.union(set2))
        
        return intersection / union if union > 0 else 0.0
    
    def calculate_interests_similarity(self, user1, user2):
        """Calculate interests similarity"""
        interests1 = self.parse_json_field(user1.get('interests') or user1.get('industry_experience') or user1.get('investment_focus'))
        interests2 = self.parse_json_field(user2.get('interests') or user2.get('industry_experience') or user2.get('investment_focus'))
        
        if not interests1 or not interests2:
            return 0.0
        
        set1 = set(interests1)
        set2 = set(interests2)
        
        intersection = len(set1.intersection(set2))
        union = len(set1.union(set2))
        
        return intersection / union if union > 0 else 0.0
    
    def calculate_experience_similarity(self, user1, user2):
        """Calculate experience similarity"""
        exp1 = user1.get('years_of_experience', 0) or 0
        exp2 = user2.get('years_of_experience', 0) or 0
        
        if exp1 == 0 and exp2 == 0:
            return 0.5  # Neutral if both have no experience
        
        if exp1 == 0 or exp2 == 0:
            return 0.2  # Low similarity if one has no experience
        
        # Calculate similarity based on experience difference
        max_exp = max(exp1, exp2)
        diff = abs(exp1 - exp2)
        
        return 1 - (diff / max_exp)
    
    def parse_json_field(self, field):
        """Parse JSON field safely"""
        if not field:
            return []
        
        if isinstance(field, str):
            try:
                return json.loads(field)
            except:
                return [field]
        
        if isinstance(field, list):
            return field
        
        return []
    
    def get_matches_for_user(self, user_id, limit=10):
        """Get matches for a specific user"""
        users = self.get_users_data()
        
        # Find target user
        target_user = None
        for user in users:
            if user['user_id'] == user_id:
                target_user = user
                break
        
        if not target_user:
            return []
        
        # Calculate scores for all other users
        matches = []
        for user in users:
            if user['user_id'] == user_id:
                continue
            
            score = self.calculate_similarity(target_user, user)
            
            if score > 0.3:  # Only include matches above threshold
                matches.append({
                    'user_id': user['user_id'],
                    'score': score,
                    'user_type': user['user_type']
                })
        
        # Sort by score and return top matches
        matches.sort(key=lambda x: x['score'], reverse=True)
        return matches[:limit]

# Initialize service
ml_service = SimpleMLService()

@app.route('/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    return jsonify({
        'status': 'healthy',
        'ml_model_trained': ml_service.is_trained
    })

@app.route('/train', methods=['POST'])
def train_model():
    """Train the ML model (no-op for simple service)"""
    return jsonify({
        'status': 'success',
        'message': 'Simple ML model is always ready',
        'is_trained': True
    })

@app.route('/matches/<int:user_id>', methods=['GET'])
def get_matches(user_id):
    """Get matches for a specific user"""
    try:
        limit = request.args.get('limit', 10, type=int)
        
        # Get matches using simple ML
        matches = ml_service.get_matches_for_user(user_id, limit)
        
        # Get user details for matches
        users = ml_service.get_users_data()
        user_dict = {user['user_id']: user for user in users}
        
        result_matches = []
        for match in matches:
            user_data = user_dict.get(match['user_id'])
            if not user_data:
                continue
            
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
        
        return jsonify({
            'status': 'success',
            'matches': result_matches,
            'total_matches': len(result_matches)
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
        users = ml_service.get_users_data()
        
        # Count users by type
        user_types = {}
        for user in users:
            user_type = user['user_type']
            user_types[user_type] = user_types.get(user_type, 0) + 1
        
        stats = {
            'total_users': len(users),
            'total_matches': 0,  # We don't store matches in this simple version
            'users_by_type': user_types,
            'average_match_score': 0.0,  # We don't store this either
            'ml_model_trained': ml_service.is_trained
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
    print("Starting Simple ML Matchmaking API...")
    print("ML Model Trained: True (Simple Algorithm)")
    print("Service available at: http://localhost:5000")
    
    app.run(host='127.0.0.1', port=5000, debug=True)
