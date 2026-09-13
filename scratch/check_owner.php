<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$user = User::where('email', 'priyankalongre371@gmail.com')->first();
if ($user) {
    echo "Found: " . $user->name . " | Role: " . $user->role . " | ID: " . $user->id . "\n";
} else {
    echo "NOT FOUND\n";
}
// Also check property types & categories available
use App\Models\PropertyType;
use App\Models\PropertyCategory;
$types = PropertyType::all();
foreach($types as $t) echo "Type: {$t->id} - {$t->name}\n";
$cats = PropertyCategory::all();
foreach($cats as $c) echo "Cat: {$c->id} - {$c->name} (type_id: {$c->property_type_id})\n";
