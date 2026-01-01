<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #d39b00;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border: 1px solid #ddd;
        }
        .field {
            margin-bottom: 20px;
        }
        .field-label {
            font-weight: bold;
            color: #000;
            margin-bottom: 5px;
        }
        .field-value {
            color: #555;
            padding: 10px;
            background-color: #fff;
            border-left: 3px solid #000;
        }
        .footer {
            margin-top: 20px;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>New Contact Form Submission</h1>
        <p>JFM Corporation (M) Sdn Bhd</p>
    </div>
    
    <div class="content">
        <p>Anda telah menerima mesej baru dari borang hubungi kami:</p>
        
        <div class="field">
            <div class="field-label">Nama :</div>
            <div class="field-value">{{ $contactData['name'] }}</div>
        </div>
        
        <div class="field">
            <div class="field-label">E-mel :</div>
            <div class="field-value">{{ $contactData['email'] }}</div>
        </div>
        
        <div class="field">
            <div class="field-label">No. Telefon :</div>
            <div class="field-value">{{ $contactData['pnumber'] }}</div>
        </div>
        
        <div class="field">
            <div class="field-label">Mesej :</div>
            <div class="field-value">{{ $contactData['message'] }}</div>
        </div>
    </div>
    
    <div class="footer">
        <p>This email was sent from the contact form on jfmcorporation.com.my.</p>
        <p>You can reply directly to this email to respond to {{ $contactData['name'] }}.</p>
    </div>
</body>
</html>

