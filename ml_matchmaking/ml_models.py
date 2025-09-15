import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestRegressor, GradientBoostingRegressor
from sklearn.linear_model import LogisticRegression
from sklearn.svm import SVR
from sklearn.model_selection import train_test_split, cross_val_score
from sklearn.metrics import mean_squared_error, r2_score, mean_absolute_error
from sklearn.preprocessing import StandardScaler
import joblib
import os
from feature_engineering import FeatureEngineer
from database import DatabaseManager

class MLMatchmakingModel:
    def __init__(self):
        self.feature_engineer = FeatureEngineer()
        self.db_manager = DatabaseManager()
        self.models = {}
        self.scalers = {}
        self.is_trained = False
        
    def prepare_training_data(self):
        """Prepare training data from existing matches and user interactions"""
        print("Preparing training data...")
        
        # Get user data
        users_df = self.db_manager.get_users_data()
        matches_df = self.db_manager.get_matches_data()
        
        # Create user features
        user_features_df = self.feature_engineer.create_user_features(users_df)
        user_features_df['user_id'] = users_df['user_id'].values
        
        # Create training pairs
        training_pairs = []
        
        # Use existing matches as positive examples
        for _, match in matches_df.iterrows():
            user1_id = match['user1_id']
            user2_id = match['user2_id']
            
            user1_features = user_features_df[user_features_df['user_id'] == user1_id].iloc[0]
            user2_features = user_features_df[user_features_df['user_id'] == user2_id].iloc[0]
            
            # Calculate similarity features
            similarity_features = self.feature_engineer.calculate_similarity_features(
                user1_features, user2_features
            )
            
            # Use actual match score as target
            target = match['match_score']
            
            # Add mutual like bonus
            if match['is_mutual']:
                target += 0.2
            
            training_pairs.append({
                **similarity_features,
                'target': min(target, 1.0)  # Cap at 1.0
            })
        
        # Generate negative examples (random pairs with low scores)
        if len(training_pairs) < 100:  # If we don't have enough positive examples
            print("Generating synthetic training data...")
            user_ids = user_features_df['user_id'].tolist()
            
            for _ in range(200):  # Generate 200 synthetic examples
                user1_id, user2_id = np.random.choice(user_ids, 2, replace=False)
                
                user1_features = user_features_df[user_features_df['user_id'] == user1_id].iloc[0]
                user2_features = user_features_df[user_features_df['user_id'] == user2_id].iloc[0]
                
                similarity_features = self.feature_engineer.calculate_similarity_features(
                    user1_features, user2_features
                )
                
                # Generate synthetic target based on similarity
                base_score = (
                    similarity_features['text_similarity'] * 0.3 +
                    similarity_features['skills_jaccard'] * 0.3 +
                    similarity_features['interests_jaccard'] * 0.2 +
                    similarity_features['type_compatibility'] * 0.2
                )
                
                # Add some noise
                target = max(0, min(1, base_score + np.random.normal(0, 0.1)))
                
                training_pairs.append({
                    **similarity_features,
                    'target': target
                })
        
        return pd.DataFrame(training_pairs)
    
    def train_models(self):
        """Train multiple ML models and select the best one"""
        print("Training ML models...")
        
        # Prepare training data
        training_data = self.prepare_training_data()
        
        if len(training_data) == 0:
            print("No training data available. Using default model.")
            return
        
        # Separate features and target
        feature_columns = [col for col in training_data.columns if col != 'target']
        X = training_data[feature_columns]
        y = training_data['target']
        
        # Split data
        X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)
        
        # Scale features
        self.scalers['main'] = StandardScaler()
        X_train_scaled = self.scalers['main'].fit_transform(X_train)
        X_test_scaled = self.scalers['main'].transform(X_test)
        
        # Define models to try
        models_to_try = {
            'random_forest': RandomForestRegressor(n_estimators=100, random_state=42),
            'gradient_boosting': GradientBoostingRegressor(n_estimators=100, random_state=42),
            'svr': SVR(kernel='rbf', C=1.0, gamma='scale'),
            'logistic_regression': LogisticRegression(random_state=42, max_iter=1000)
        }
        
        best_model = None
        best_score = -np.inf
        best_model_name = None
        
        # Train and evaluate models
        for name, model in models_to_try.items():
            print(f"Training {name}...")
            
            try:
                if name == 'logistic_regression':
                    # For logistic regression, we need to scale the target to 0-1
                    y_train_scaled = y_train
                    y_test_scaled = y_test
                    model.fit(X_train_scaled, y_train_scaled)
                    y_pred = model.predict(X_test_scaled)
                else:
                    model.fit(X_train_scaled, y_train)
                    y_pred = model.predict(X_test_scaled)
                
                # Calculate R² score
                r2 = r2_score(y_test, y_pred)
                mse = mean_squared_error(y_test, y_pred)
                mae = mean_absolute_error(y_test, y_pred)
                
                print(f"{name} - R²: {r2:.4f}, MSE: {mse:.4f}, MAE: {mae:.4f}")
                
                if r2 > best_score:
                    best_score = r2
                    best_model = model
                    best_model_name = name
                    
            except Exception as e:
                print(f"Error training {name}: {e}")
                continue
        
        # Save the best model
        if best_model is not None:
            self.models['main'] = best_model
            self.is_trained = True
            print(f"Best model: {best_model_name} with R² score: {best_score:.4f}")
            
            # Save model to disk
            self.save_models()
        else:
            print("No models could be trained successfully.")
    
    def predict_match_score(self, user1_features, user2_features):
        """Predict match score between two users"""
        if not self.is_trained:
            # Fallback to simple similarity calculation
            return self._fallback_similarity(user1_features, user2_features)
        
        # Calculate similarity features
        similarity_features = self.feature_engineer.calculate_similarity_features(
            user1_features, user2_features
        )
        
        # Convert to DataFrame
        features_df = pd.DataFrame([similarity_features])
        
        # Scale features
        feature_columns = list(similarity_features.keys())
        X = features_df[feature_columns]
        X_scaled = self.scalers['main'].transform(X)
        
        # Make prediction
        prediction = self.models['main'].predict(X_scaled)[0]
        
        # Ensure prediction is between 0 and 1
        return max(0, min(1, prediction))
    
    def _fallback_similarity(self, user1_features, user2_features):
        """Fallback similarity calculation when ML model is not available"""
        similarity_features = self.feature_engineer.calculate_similarity_features(
            user1_features, user2_features
        )
        
        # Simple weighted average
        score = (
            similarity_features['text_similarity'] * 0.3 +
            similarity_features['skills_jaccard'] * 0.3 +
            similarity_features['interests_jaccard'] * 0.2 +
            similarity_features['type_compatibility'] * 0.2
        )
        
        return max(0, min(1, score))
    
    def get_matches_for_user(self, user_id, limit=10):
        """Get matches for a specific user using ML"""
        print(f"Getting ML matches for user {user_id}...")
        
        # Get all users
        users_df = self.db_manager.get_users_data()
        user_features_df = self.feature_engineer.create_user_features(users_df)
        user_features_df['user_id'] = users_df['user_id'].values
        
        # Get target user features
        target_user_features = user_features_df[user_features_df['user_id'] == user_id]
        if len(target_user_features) == 0:
            return []
        
        target_user_features = target_user_features.iloc[0]
        
        # Calculate scores for all other users
        matches = []
        for _, other_user in user_features_df.iterrows():
            if other_user['user_id'] == user_id:
                continue
            
            score = self.predict_match_score(target_user_features, other_user)
            
            if score > 0.3:  # Only include matches above threshold
                matches.append({
                    'user_id': other_user['user_id'],
                    'score': score,
                    'user_type': other_user['user_type']
                })
        
        # Sort by score and return top matches
        matches.sort(key=lambda x: x['score'], reverse=True)
        return matches[:limit]
    
    def save_models(self):
        """Save trained models to disk"""
        if not os.path.exists('models'):
            os.makedirs('models')
        
        for name, model in self.models.items():
            joblib.dump(model, f'models/{name}_model.pkl')
        
        for name, scaler in self.scalers.items():
            joblib.dump(scaler, f'models/{name}_scaler.pkl')
        
        print("Models saved to disk.")
    
    def load_models(self):
        """Load trained models from disk"""
        try:
            if os.path.exists('models/main_model.pkl'):
                self.models['main'] = joblib.load('models/main_model.pkl')
                self.scalers['main'] = joblib.load('models/main_scaler.pkl')
                self.is_trained = True
                print("Models loaded from disk.")
                return True
        except Exception as e:
            print(f"Error loading models: {e}")
        
        return False
