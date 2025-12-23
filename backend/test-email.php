<?php

require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use Illuminate\Support\Facades\Mail;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Get comma-separated emails and convert to array
    $emailsString = env('ADMIN_NOTIFICATION_EMAIL', 'karnnischal339@gmail.com');
    $emails = array_map('trim', explode(',', $emailsString));
    
    echo "📧 Sending test email to:\n";
    foreach ($emails as $email) {
        echo "   - $email\n";
    }
    echo "\n";
    
    Mail::raw('🎉 Email notifications are working! This is a test message from Engineers Vlogs.', function ($message) use ($emails) {
        $message->to($emails)
                ->subject('✅ Test Email - Engineers Vlogs');
    });
    
    echo "✅ Test email sent successfully!\n";
    echo "Check all inboxes!\n";
} catch (Exception $e) {
    echo "❌ Error sending email: " . $e->getMessage() . "\n";
}