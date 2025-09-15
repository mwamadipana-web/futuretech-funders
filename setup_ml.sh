#!/bin/bash

echo "🚀 Setting up ML Matchmaking Service..."

# Check if Python 3 is installed
if ! command -v python3 &> /dev/null; then
    echo "❌ Python 3 is not installed. Please install Python 3.8 or higher."
    exit 1
fi

# Check if pip is installed
if ! command -v pip3 &> /dev/null; then
    echo "❌ pip3 is not installed. Please install pip3."
    exit 1
fi

# Create virtual environment
echo "📦 Creating Python virtual environment..."
cd ml_matchmaking
python3 -m venv venv

# Activate virtual environment
echo "🔧 Activating virtual environment..."
source venv/bin/activate

# Install dependencies
echo "📚 Installing Python dependencies..."
pip install -r requirements.txt

# Create .env file if it doesn't exist
if [ ! -f .env ]; then
    echo "⚙️ Creating .env file..."
    cp env_example.txt .env
    echo "📝 Please edit ml_matchmaking/.env with your database credentials"
fi

# Create models directory
mkdir -p models

echo "✅ ML Matchmaking Service setup complete!"
echo ""
echo "Next steps:"
echo "1. Edit ml_matchmaking/.env with your database credentials"
echo "2. Start the ML service: cd ml_matchmaking && python flask_api.py"
echo "3. Train the model by making a POST request to http://localhost:5000/train"
echo "4. Test the integration with your Laravel app"
echo ""
echo "To start the service:"
echo "cd ml_matchmaking"
echo "source venv/bin/activate"
echo "python flask_api.py"
