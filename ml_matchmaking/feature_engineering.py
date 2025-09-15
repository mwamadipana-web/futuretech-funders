import pandas as pd
import numpy as np
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.preprocessing import StandardScaler, LabelEncoder
import json
import re
from textdistance import jaro_winkler, cosine
import nltk
from nltk.corpus import stopwords
from nltk.tokenize import word_tokenize
from nltk.stem import WordNetLemmatizer

# Download required NLTK data
try:
    nltk.data.find('tokenizers/punkt')
    nltk.data.find('corpora/stopwords')
    nltk.data.find('corpora/wordnet')
except LookupError:
    nltk.download('punkt')
    nltk.download('stopwords')
    nltk.download('wordnet')

class FeatureEngineer:
    def __init__(self):
        # Simplified approach - no TF-IDF for now
        self.scaler = StandardScaler()
        self.label_encoders = {}
        self.lemmatizer = WordNetLemmatizer()
        self.stop_words = set(stopwords.words('english'))
        
    def preprocess_text(self, text):
        """Clean and preprocess text data"""
        if pd.isna(text) or text == '':
            return ''
        
        # Convert to string and lowercase
        text = str(text).lower()
        
        # Remove special characters and digits
        text = re.sub(r'[^a-zA-Z\s]', '', text)
        
        # Tokenize and remove stopwords
        tokens = word_tokenize(text)
        tokens = [self.lemmatizer.lemmatize(token) for token in tokens if token not in self.stop_words]
        
        return ' '.join(tokens)
    
    def extract_skills_features(self, skills_data):
        """Extract features from skills arrays"""
        if pd.isna(skills_data):
            return []
        
        try:
            if isinstance(skills_data, str):
                skills = json.loads(skills_data)
            else:
                skills = skills_data
        except:
            return []
        
        return [self.preprocess_text(skill) for skill in skills if skill]
    
    def extract_interests_features(self, interests_data):
        """Extract features from interests arrays"""
        if pd.isna(interests_data):
            return []
        
        try:
            if isinstance(interests_data, str):
                interests = json.loads(interests_data)
            else:
                interests = interests_data
        except:
            return []
        
        return [self.preprocess_text(interest) for interest in interests if interest]
    
    def create_user_features(self, df):
        """Create comprehensive feature matrix for users"""
        features = []
        
        for _, user in df.iterrows():
            user_features = {}
            
            # Basic features
            user_features['user_type'] = user['user_type']
            user_features['has_student_profile'] = 1 if pd.notna(user['first_name']) else 0
            user_features['has_mentor_profile'] = 1 if pd.notna(user['mentor_company']) else 0
            user_features['has_investor_profile'] = 1 if pd.notna(user['investor_company']) else 0
            
            # Text features
            user_features['bio_processed'] = self.preprocess_text(user['bio'])
            user_features['field_of_study_processed'] = self.preprocess_text(user['field_of_study'])
            user_features['university_processed'] = self.preprocess_text(user['university'])
            
            # Skills and interests
            user_features['skills_list'] = self.extract_skills_features(user['skills'])
            user_features['interests_list'] = self.extract_interests_features(user['interests'])
            user_features['expertise_list'] = self.extract_skills_features(user['areas_of_expertise'])
            user_features['industry_list'] = self.extract_interests_features(user['industry_experience'])
            user_features['investment_focus_list'] = self.extract_interests_features(user['investment_focus'])
            user_features['investment_preferences_list'] = self.extract_skills_features(user['investment_preferences'])
            
            # Numerical features
            user_features['years_of_experience'] = user['years_of_experience'] if pd.notna(user['years_of_experience']) else 0
            user_features['total_investments'] = user['total_investments'] if pd.notna(user['total_investments']) else 0
            user_features['average_rating'] = user['average_rating'] if pd.notna(user['average_rating']) else 0
            
            # Combined text for TF-IDF
            all_text = []
            all_text.append(user_features['bio_processed'])
            all_text.append(user_features['field_of_study_processed'])
            all_text.append(' '.join(user_features['skills_list']))
            all_text.append(' '.join(user_features['interests_list']))
            all_text.append(' '.join(user_features['expertise_list']))
            all_text.append(' '.join(user_features['industry_list']))
            all_text.append(' '.join(user_features['investment_focus_list']))
            all_text.append(' '.join(user_features['investment_preferences_list']))
            
            user_features['combined_text'] = ' '.join(all_text)
            
            features.append(user_features)
        
        return pd.DataFrame(features)
    
    def calculate_similarity_features(self, user1_features, user2_features):
        """Calculate similarity features between two users"""
        similarities = {}
        
        # Text similarity using simple string matching
        if user1_features['combined_text'] and user2_features['combined_text']:
            text1 = str(user1_features['combined_text']).lower()
            text2 = str(user2_features['combined_text']).lower()
            # Simple Jaro-Winkler similarity
            similarities['text_similarity'] = jaro_winkler(text1, text2)
        else:
            similarities['text_similarity'] = 0.0
        
        # Skills similarity
        skills1 = set(user1_features['skills_list'])
        skills2 = set(user2_features['skills_list'])
        if skills1 and skills2:
            similarities['skills_jaccard'] = len(skills1.intersection(skills2)) / len(skills1.union(skills2))
            similarities['skills_overlap'] = len(skills1.intersection(skills2)) / max(len(skills1), len(skills2))
        else:
            similarities['skills_jaccard'] = 0.0
            similarities['skills_overlap'] = 0.0
        
        # Interests similarity
        interests1 = set(user1_features['interests_list'])
        interests2 = set(user2_features['interests_list'])
        if interests1 and interests2:
            similarities['interests_jaccard'] = len(interests1.intersection(interests2)) / len(interests1.union(interests2))
        else:
            similarities['interests_jaccard'] = 0.0
        
        # Experience similarity
        exp1 = user1_features['years_of_experience']
        exp2 = user2_features['years_of_experience']
        if exp1 > 0 and exp2 > 0:
            similarities['experience_similarity'] = 1 - abs(exp1 - exp2) / max(exp1, exp2)
        else:
            similarities['experience_similarity'] = 0.0
        
        # User type compatibility
        type1 = user1_features['user_type']
        type2 = user2_features['user_type']
        
        # Define compatibility matrix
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
        
        similarities['type_compatibility'] = compatibility_matrix.get((type1, type2), 0.0)
        
        return similarities
