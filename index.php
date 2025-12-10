<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Finance Manager</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .welcome-container {
            text-align: center;
            color: white;
            padding: 40px;
            max-width: 600px;
        }

        .welcome-container h1 {
            font-size: 3em;
            margin-bottom: 20px;
            animation: fadeInDown 1s ease;
        }

        .welcome-container p {
            font-size: 1.3em;
            margin-bottom: 40px;
            opacity: 0.9;
            animation: fadeInUp 1s ease;
        }

        .get-started-btn {
            background: white;
            color: #667eea;
            border: none;
            padding: 15px 50px;
            font-size: 1.2em;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1.5s ease;
        }

        .get-started-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .app-container {
            display: none;
            width: 100%;
            height: 100vh;
        }

        .app-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <!-- Welcome Screen -->
    <div class="welcome-container" id="welcomeScreen">
        <h1>💰 Welcome to Your Personal Finance Manager</h1>
        <p>Take control of your finances and start managing your money smartly today!</p>
        <button class="get-started-btn" onclick="startApp()">Get Started</button>
    </div>

    <!-- App Container -->
    <div class="app-container" id="appContainer">
        <iframe src="https://v0-personal-finance-manager-mu.vercel.app/" 
                title="Personal Finance Manager">
        </iframe>
    </div>

    <script>
        function startApp() {
            document.getElementById('welcomeScreen').style.display = 'none';
            document.getElementById('appContainer').style.display = 'block';
        }
    </script>
</body>
</html>
