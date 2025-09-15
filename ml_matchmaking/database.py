import pymysql
import pandas as pd
from sqlalchemy import create_engine
from config import DB_CONFIG

class DatabaseManager:
    def __init__(self):
        self.connection_string = f"mysql+pymysql://{DB_CONFIG['user']}:{DB_CONFIG['password']}@{DB_CONFIG['host']}:{DB_CONFIG['port']}/{DB_CONFIG['database']}?charset={DB_CONFIG['charset']}"
        self.engine = create_engine(self.connection_string)
    
    def get_users_data(self):
        """Get all users with their profiles"""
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
        
        return pd.read_sql(query, self.engine)
    
    def get_projects_data(self):
        """Get all projects with their details"""
        query = """
        SELECT 
            p.id,
            p.student_id,
            p.title,
            p.description,
            p.category,
            p.funding_amount_needed,
            p.funding_stage,
            p.development_stage,
            p.status
        FROM projects p
        WHERE p.status = 'active'
        """
        
        return pd.read_sql(query, self.engine)
    
    def get_matches_data(self):
        """Get existing matches for training"""
        query = """
        SELECT 
            user1_id,
            user2_id,
            match_score,
            match_type,
            is_mutual,
            user1_liked,
            user2_liked,
            created_at
        FROM matches
        """
        
        return pd.read_sql(query, self.engine)
