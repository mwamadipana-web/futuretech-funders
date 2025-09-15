@echo off
echo 🚀 Setting up ML Matchmaking Service...

REM Check if Python 3 is installed
python --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Python 3 is not installed. Please install Python 3.8 or higher.
    pause
    exit /b 1
)

REM Check if pip is installed
pip --version >nul 2>&1
if errorlevel 1 (
    echo ❌ pip is not installed. Please install pip.
    pause
    exit /b 1
)

REM Create virtual environment
echo 📦 Creating Python virtual environment...
cd ml_matchmaking
python -m venv venv

REM Activate virtual environment
echo 🔧 Activating virtual environment...
call venv\Scripts\activate.bat

REM Install dependencies
echo 📚 Installing Python dependencies...
pip install -r requirements.txt

REM Create .env file if it doesn't exist
if not exist .env (
    echo ⚙️ Creating .env file...
    copy env_example.txt .env
    echo 📝 Please edit ml_matchmaking\.env with your database credentials
)

REM Create models directory
if not exist models mkdir models

echo ✅ ML Matchmaking Service setup complete!
echo.
echo Next steps:
echo 1. Edit ml_matchmaking\.env with your database credentials
echo 2. Start the ML service: cd ml_matchmaking ^&^& python flask_api.py
echo 3. Train the model by making a POST request to http://localhost:5000/train
echo 4. Test the integration with your Laravel app
echo.
echo To start the service:
echo cd ml_matchmaking
echo venv\Scripts\activate.bat
echo python flask_api.py
pause
