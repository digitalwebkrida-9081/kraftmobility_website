<!DOCTYPE html>
<html>
<head>
    <title>New Contact Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            overflow: hidden;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
        }
        .content {
            padding: 20px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
        }
        .details-table th, .details-table td {
            text-align: left;
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .details-table th {
            width: 40%;
            color: #555;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 10px;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Contact Form Submission</h2>
        </div>
        
        <div class="content">
            <p>You have received a new message from the Kraft Mobility website contact form.</p>
            
            <h3>Applicant Details</h3>
            <table class="details-table">
                <tr>
                    <th>First Name</th>
                    <td>{{ $contactData['first_name'] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Last Name</th>
                    <td>{{ $contactData['last_name'] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $contactData['email'] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td>{{ $contactData['phone'] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Company Name</th>
                    <td>{{ $contactData['company_name'] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Moving From / To</th>
                    <td>{{ $contactData['country'] ?? 'N/A' }}</td>
                </tr>
            </table>

            <h3>Requirements</h3>
            <p>{{ $contactData['requirement'] ?? 'N/A' }}</p>
        </div>

        <div class="footer">
            <p>This email was generated automatically from the Kraft Mobility website.</p>
        </div>
    </div>
</body>
</html>
