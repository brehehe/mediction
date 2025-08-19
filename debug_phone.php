<?php

require_once 'bootstrap/app.php';

// Boot Laravel
$app = require_once 'bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Crypt;

echo "=== Debug Phone Number Conflict ===\n";

$phone = '085656629097';
echo "Searching for phone: {$phone}\n";

$users = User::where('phone', $phone)
    ->where('type_user', 'patient')
    ->with(['userDetail', 'patient'])
    ->get();

echo "Found " . $users->count() . " users with this phone number\n\n";

foreach ($users as $user) {
    echo "--- User ID: {$user->id} ---\n";
    echo "Name: {$user->name}\n";
    echo "Company ID: {$user->company_id}\n";
    echo "Phone: {$user->phone}\n";
    echo "Email: {$user->email}\n";
    echo "Deleted at: " . ($user->deleted_at ? $user->deleted_at->format('Y-m-d H:i:s') : 'null') . "\n";

    if ($user->patient) {
        echo "Identity card mother: " . ($user->patient->identity_card_mother ? 'true' : 'false') . "\n";
    } else {
        echo "Patient record: null\n";
    }

    if ($user->userDetail && $user->userDetail->identity_card) {
        try {
            $decryptedNik = Crypt::decryptString($user->userDetail->identity_card);
            $maskedNik = substr($decryptedNik, 0, 4) . '****' . substr($decryptedNik, -4);
            echo "NIK: {$maskedNik}\n";
        } catch (Exception $e) {
            echo "NIK: failed to decrypt\n";
        }
    } else {
        echo "NIK: null\n";
    }

    echo "\n";
}
