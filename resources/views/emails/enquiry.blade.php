<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Enquiry</title>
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
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 0 0 5px 5px;
        }
        .detail-row {
            margin: 10px 0;
            padding: 10px;
            background-color: white;
            border-left: 3px solid #4CAF50;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .value {
            color: #333;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
      <h2 style="margin:0; padding:0;">New Enquiry Received from NiralaTrio</h2>
    </div>
    <div class="content">
        <p>You have received a new enquiry. Details are below:</p>
        
        <div class="detail-row">
            <div class="label">Name:</div>
            <div class="value">{{ $enquiry->name }}</div>
        </div>
        
        <div class="detail-row">
            <div class="label">Email:</div>
            <div class="value">{{ $enquiry->email }}</div>
        </div>
        
        <div class="detail-row">
            <div class="label">Phone:</div>
            <div class="value">{{ $enquiry->phone }}</div>
        </div>
        
        <div class="detail-row">
            <div class="label">Submitted At:</div>
            <div class="value">{{ $enquiry->created_at->format('d M Y, h:i A') }}</div>
        </div>
        
        <p style="margin-top: 20px; color: #666; font-size: 14px;">
            This is an automated notification. Please respond to the enquiry as soon as possible.
        </p>
    </div>
</body>
</html>