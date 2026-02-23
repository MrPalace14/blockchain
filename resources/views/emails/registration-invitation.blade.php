
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #4CAF50;
        }
        .header h1 {
            color: #4CAF50;
            margin: 0;
        }
        .content {
            padding: 20px 0;
        }
        .button {
            display: inline-block;
            padding: 14px 28px;
            background-color: #4CAF50;
            color: white !important;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
            text-align: center;
        }
        .button:hover {
            background-color: #45a049;
        }
        .info-box {
            background-color: #f9f9f9;
            padding: 15px;
            border-left: 4px solid #4CAF50;
            margin: 20px 0;
        }
        .info-box strong {
            color: #4CAF50;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
        .warning {
            color: #e74c3c;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>University of Buea</h1>
            <p>Blockchain Credential System</p>
        </div>

        <div class="content">
            <h2>Welcome to UB Credential System</h2>
            
            <p>Dear Student,</p>
            
            <p>The University of Buea is launching a new <strong>blockchain-based credential verification system</strong>.</p>
            
            <p>You have been invited to create your account. Click the button below to complete your registration:</p>
            
            <div style="text-align: center;">
                <a href="{{ $registrationLink }}" class="button">Create My Account</a>
            </div>
            
            <div class="info-box">
                <p><strong>Your Matriculation Number:</strong> {{ $invitation->matriculation_number }}</p>
                <p><strong>Registration Email:</strong> {{ $invitation->email }}</p>
            </div>
            
            <p class="warning">⚠️ Important:</p>
            <ul>
                <li>This link expires on <strong>{{ $invitation->token_expires_at->format('F d, Y \a\t g:i A') }}</strong></li>
                <li>This link can only be used <strong>once</strong></li>
                <li>Keep this link secure and do not share it</li>
            </ul>
            
            <p>After registration, your account will be reviewed by the university before activation.</p>
            
            <p>If you did not request this invitation or have any questions, please contact the university registry office.</p>
        </div>

        <div class="footer">
            <p><strong>University of Buea</strong><br>
            Registry Department<br>
            P.O. Box 63, Buea, Cameroon<br>
            Email: registry@ubuea.cm</p>
        </div>
    </div>
</body>
</html>