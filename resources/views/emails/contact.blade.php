<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Message - Karunadu Hotel</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f8f6f2;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid rgba(212, 160, 23, 0.15);
        }
        .header {
            background: linear-gradient(135deg, #6b0f0f 0%, #1a0a00 100%);
            padding: 30px 40px;
            text-align: center;
            border-bottom: 3px solid #d4a017;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .header p {
            color: #d4a017;
            margin: 5px 0 0 0;
            font-size: 14px;
            font-style: italic;
            letter-spacing: 0.5px;
        }
        .content {
            padding: 40px;
        }
        .intro {
            font-size: 16px;
            color: #4a4a4a;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background-color: #faf8f5;
            border-radius: 8px;
            overflow: hidden;
        }
        .info-table th, .info-table td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #f0eae1;
        }
        .info-table th {
            width: 30%;
            background-color: #f3ede2;
            color: #6b0f0f;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-table td {
            color: #2c2c2c;
            font-size: 15px;
        }
        .message-box {
            background-color: #faf8f5;
            border-left: 4px solid #d4a017;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 0 8px 8px 0;
        }
        .message-title {
            font-weight: 700;
            color: #6b0f0f;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }
        .message-text {
            color: #2c2c2c;
            font-size: 15px;
            line-height: 1.6;
            white-space: pre-wrap;
        }
        .action-button-container {
            text-align: center;
            margin-top: 35px;
            margin-bottom: 15px;
        }
        .action-button {
            display: inline-block;
            background: linear-gradient(135deg, #6b0f0f 0%, #8b1c1c 100%);
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 30px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 30px;
            box-shadow: 0 4px 10px rgba(107, 15, 15, 0.2);
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        .footer {
            background-color: #1a0a00;
            color: #a8a8a8;
            text-align: center;
            padding: 25px 40px;
            font-size: 12px;
            border-top: 1px solid #331500;
        }
        .footer p {
            margin: 5px 0;
            line-height: 1.5;
        }
        .footer a {
            color: #d4a017;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Karunadu Hotel</h1>
            <p>Customer Relationship Management</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="intro">
                <p>Hello Admin,</p>
                <p>You have received a new contact inquiry submitted through the Karunadu Hotel website contact page. Here are the details:</p>
            </div>

            <!-- Submission Details -->
            <table class="info-table">
                <tr>
                    <th>Sender Name</th>
                    <td>{{ $contactMessage->name }}</td>
                </tr>
                <tr>
                    <th>Email Address</th>
                    <td><a href="mailto:{{ $contactMessage->email }}" style="color: #6b0f0f; text-decoration: none;">{{ $contactMessage->email }}</a></td>
                </tr>
                <tr>
                    <th>Phone Number</th>
                    <td>{{ $contactMessage->phone ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Subject</th>
                    <td>{{ $contactMessage->subject }}</td>
                </tr>
                <tr>
                    <th>Received At</th>
                    <td>{{ $contactMessage->created_at->format('M d, Y h:i A') }}</td>
                </tr>
            </table>

            <!-- Message Details -->
            <div class="message-box">
                <div class="message-title">Message</div>
                <div class="message-text">{{ $contactMessage->message }}</div>
            </div>

            <!-- Action Button -->
            <div class="action-button-container">
                <a href="mailto:{{ $contactMessage->email }}?subject=RE: {{ rawurlencode($contactMessage->subject) }}" class="action-button">
                    Reply to customer
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an automated notification from the Karunadu Hotel portal.</p>
            <p>&copy; {{ date('Y') }} <a href="{{ config('app.url') }}">Karunadu Hotel</a>. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
