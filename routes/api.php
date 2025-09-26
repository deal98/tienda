<?php

use App\Http\Controllers\ItemController;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

// Login con manejo de errores
Route::post('/login', function(Request $request) {
    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Credenciales incorrectas'], 401);
    }

    $token = $user->createToken('api_token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token,
    ]);
});

// Ruta protegida
Route::middleware('auth:sanctum')->get('/perfil', function (Request $request) {
    return $request->user();
});

// Logout
Route::post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message' => 'Sesión cerrada']);
})->middleware('auth:sanctum');

// Grupo de rutas protegidas por el middleware de autenticación
Route::middleware('auth:sanctum')->group(function () {

    // Las siguientes 5 rutas gestionan el CRUD de 'items'
    // Se mapean a los métodos index, store, update y destroy en el ItemController
    Route::get('/items', [ItemController::class, 'index']);
    Route::post('/items', [ItemController::class, 'store']);
    Route::put('/items/{item}', [ItemController::class, 'update']);
    Route::delete('/items/{item}', [ItemController::class, 'destroy']);


    // Ruta de ejemplo para obtener el usuario autenticado
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});