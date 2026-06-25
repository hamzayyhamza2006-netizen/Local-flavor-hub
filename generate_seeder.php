<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

function esc($v) {
    if ($v === null) return 'null';
    if ($v instanceof \Carbon\Carbon || $v instanceof \Illuminate\Support\Carbon) {
        return "'" . $v->format('Y-m-d H:i:s') . "'";
    }
    return var_export($v, true);
}

$out = "<?php\n\nnamespace Database\Seeders;\n\nuse App\Models\User;\nuse App\Models\Cuisine;\nuse App\Models\Recipe;\nuse App\Models\ChefRequest;\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\Hash;\n\nclass DataPreserveSeeder extends Seeder\n{\n    public function run(): void\n    {\n        // ===== Users =====\n        // Default login password for all users: password\n";

$users = App\Models\User::orderBy('id')->get();
$userNum = 0;
$userVars = [];
foreach ($users as $u) {
    $userNum++;
    $varName = '$user' . $userNum;
    $userVars[$u->id] = $varName;
    $out .= "        {$varName} = User::create([\n";
    $out .= "            'name' => " . esc($u->name) . ",\n";
    $out .= "            'email' => " . esc($u->email) . ",\n";
    $out .= "            'password' => Hash::make('password'),\n";
    $out .= "            'role' => " . esc($u->role) . ",\n";
    $out .= "            'commission_rate' => {$u->commission_rate},\n";
    $out .= "            'earnings' => {$u->earnings},\n";
    $out .= "        ]);\n";
    // Set non-fillable fields
    $nonFillable = [];
    if ($u->total_withdrawn > 0) $nonFillable[] = "'total_withdrawn' => {$u->total_withdrawn}";
    if (!empty($nonFillable)) {
        $out .= "        {$varName}->forceFill([" . implode(', ', $nonFillable) . "])->save();\n";
    }
    $out .= "\n";
}

$cuisines = App\Models\Cuisine::orderBy('id')->get();
$out .= "        // ===== Cuisines =====\n";
foreach ($cuisines as $c) {
    $out .= "        Cuisine::create([\n";
    $out .= "            'name' => " . esc($c->name) . ",\n";
    $out .= "            'name_en' => " . esc($c->name_en) . ",\n";
    $out .= "        ]);\n\n";
}

$out .= "        // ===== Recipes =====\n";
$recipes = App\Models\Recipe::orderBy('id')->get();
$recipeFields = ['name','name_en','description','description_en','kitchen','ingredients','ingredients_en','steps','steps_en','image','video_url','price','is_special','rating','total_ratings','views','is_published','status','scheduled_at'];
foreach ($recipes as $r) {
    $chefVar = $userVars[$r->chef_id] ?? '$user1';
    $out .= "        Recipe::create([\n";
    $out .= "            'chef_id' => {$chefVar}->id,\n";
    $out .= "            'cuisine_id' => {$r->cuisine_id},\n";
    foreach ($recipeFields as $f) {
        if ($r->$f !== null) {
            $out .= "            '{$f}' => " . esc($r->$f) . ",\n";
        }
    }
    $out .= "        ]);\n\n";
}

if ($out[strlen($out)-1] !== "\n") $out .= "\n";

$out .= "        // ===== Chef Requests =====\n";
$requests = App\Models\ChefRequest::orderBy('id')->get();
foreach ($requests as $rq) {
    $chefVar = $userVars[$rq->user_id] ?? '$user3';
    $out .= "        ChefRequest::create([\n";
    $out .= "            'user_id' => {$chefVar}->id,\n";
    $out .= "            'status' => " . esc($rq->status) . ",\n";
    $out .= "        ]);\n\n";
}

$out .= "    }\n}\n";
file_put_contents(__DIR__ . '/database/seeders/DataPreserveSeeder.php', $out);
echo "Seeder generated successfully.\n";
echo "Size: " . strlen($out) . " bytes\n";
