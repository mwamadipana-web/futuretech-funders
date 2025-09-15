import os
from dotenv import load_dotenv

load_dotenv()

# Database configuration
DB_CONFIG = {
    'host': os.getenv('DB_HOST', 'localhost'),
    'port': int(os.getenv('DB_PORT', 3306)),
    'user': os.getenv('DB_USERNAME', 'root'),
    'password': os.getenv('DB_PASSWORD', ''),
    'database': os.getenv('DB_DATABASE', 'futuretech-funders'),
    'charset': 'utf8mb4'
}

# ML Model configuration
ML_CONFIG = {
    'similarity_threshold': 0.3,
    'max_matches': 10,
    'feature_weights': {
        'skills': 0.4,
        'interests': 0.3,
        'experience': 0.2,
        'location': 0.1
    }
}

# Flask configuration
FLASK_CONFIG = {
    'host': '127.0.0.1',
    'port': 5000,
    'debug': True
}
