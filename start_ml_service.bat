@echo off
echo 🚀 Starting ML Matchmaking Service...

cd ml_matchmaking

echo 📁 Current directory: %CD%

REM Check if virtual environment exists
if not exist venv (
    echo ❌ Virtual environment not found. Please run setup_ml.bat first.
    pause
    exit /b 1
)

REM Activate virtual environment
echo 🔧 Activating virtual environment...
call venv\Scripts\activate.bat

REM Check if .env file exists
if not exist .env (
    echo ⚠️  .env file not found. Creating from template...
    copy env_example.txt .env
    echo 📝 Please edit .env with your database credentials before continuing.
    pause
)

REM Start the Flask API
echo 🚀 Starting Flask API server...
echo 📍 Service will be available at: http://localhost:5000
echo 📍 Health check: http://localhost:5000/health
echo.
echo Press Ctrl+C to stop the service
echo.

python flask_api.py

pause
