<?php
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\PersonaController;
    use App\Http\Controllers\AuditController;
    use App\Http\Middleware\CheckPersona; // <--- IMPORTANTE


    Route::get('/audits', [AuditController::class, 'index']);


        Route::apiResource('personas', PersonaController::class)
            ->middleware(CheckPersona::class);

