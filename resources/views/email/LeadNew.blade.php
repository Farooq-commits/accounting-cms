<!DOCTYPE html>
<html>
<head>
    <title>New Lead Stored</title>
</head>
<body>
    <h1>New Lead Information</h1>
    <p>A new lead has been stored with the following details:</p>
    <ul>
        <li>Affiliate: {{ $leadData['affiliate'] }}</li>
        <li>Contact Name: {{ $leadData['contact_name'] }}</li>
        <li>Email: {{ $leadData['email'] }}</li>
        <li>Phone: {{ $leadData['phone'] }}</li>
        <!-- Add other lead details here -->
    </ul>
    <p>Visit CMS to see all details</p>

</body>
</html>
