<?php
// Loan Application Email Script
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = 'your@email.com'; // Change to your email address
    $subject = 'New Loan Application';
    $fields = [
        // Step 1
        'loan_amount',
        // Step 2
        'loan_purpose',
        // Step 3
        'loan_priority',
        // Step 4
        'loan_business_age',
        // Step 5
        'loan_monthly_sales',
        // Step 6
        'loan_credit_score',
        // Step 7
        'industry',
        // Step 8
        'owner_first', 'owner_last', 'owner_email', 'owner_phone', 'owner_home', 'owner_apartment', 'owner_state', 'owner_city', 'owner_zip', 'owner_business', 'owner_optin',
        // Step 9
        'business_address', 'business_apartment', 'business_state', 'business_city', 'business_zip',
        // Step 10
        'business_start',
        // Step 11
        'entity_type',
        // Step 12
        'tax_id', 'dba_name', 'ownership_percentage', 'business_state', 'business_phone',
        // Step 13
        'existing_loan',
        // Step 14
        'business_profitable',
        // Step 15
        'owner_dob', 'owner_ssn',
        // Step 16
        'signature_date'
    ];
    $body = "Loan Application Details:\n\n";
    foreach ($fields as $field) {
        $val = isset($_POST[$field]) ? htmlspecialchars($_POST[$field]) : '';
        $body .= ucfirst($field) . ": " . $val . "\n";
    }
    $headers = "From: noreply@yourdomain.com\r\n";
    if (mail($to, $subject, $body, $headers)) {
        echo "<h2>Thank you! Your application has been sent.</h2>";
    } else {
        echo "<h2>Sorry, there was a problem sending your application.</h2>";
    }
} else {
    echo "<h2>Invalid request.</h2>";
}
?>
