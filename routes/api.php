<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// API Gateway routes: POST /api/login, ANY /api/auth/{proxy+}, ANY /.well-known/{proxy+}
Route::post('/api/login', [AuthController::class, 'login']);
Route::get('/.well-known/jwks.json', [AuthController::class, 'jwks']);

Route::prefix('api/auth')->group(function () {
    Route::get('/internal/migrate', function (Illuminate\Http\Request $request) {
        if ($request->header('X-Migrate-Secret') !== getenv('MIGRATE_SECRET')) {
            abort(403);
        }
        Artisan::call('migrate', ['--force' => true]);
        return response()->json(['output' => Artisan::output()]);
    });

    Route::get('/internal/seed', function (Illuminate\Http\Request $request) {
        if ($request->header('X-Migrate-Secret') !== getenv('MIGRATE_SECRET')) {
            abort(403);
        }
        $email = $request->query('email', 'owner@jasain.local');
        $password = $request->query('password', 'Jasain123!');
        $exists = \App\Models\User::where('email', $email)->exists();
        if ($exists) {
            return response()->json(['status' => 'exists', 'email' => $email]);
        }
        \App\Models\User::create([
            'tenant_id' => 'default',
            'name' => 'Owner',
            'email' => $email,
            'password' => \Illuminate\Support\Facades\Hash::make($password),
            'role' => 'owner',
            'status' => 'active',
        ]);
        return response()->json(['status' => 'created', 'email' => $email]);
    });
});
