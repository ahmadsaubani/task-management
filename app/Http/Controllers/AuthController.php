<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RefreshTokenRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function __construct(protected AuthService $service) {}

    public function register(RegisterRequest $request)
    {
        DB::beginTransaction();
        try {
            $result = $this->service->register(
                $request->name,
                $request->email,
                $request->password,
            );
    
            DB::commit();
            return ResponseHelper::success('Register success', $result, 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return ResponseHelper::errorException($e);
        }
    }

    public function login(LoginRequest $request)
    {
        try {
            $result = $this->service->login(
                $request->email,
                $request->password,
            );

            return ResponseHelper::success('Login success', $result);
        } catch (\Throwable $e) {
            return ResponseHelper::errorException($e);
        }
    }

    public function refresh(RefreshTokenRequest $request)
    {
        try {
            $result = $this->service->refresh($request->refresh_token);

            return ResponseHelper::success('Token refreshed', $result);
        } catch (\Throwable $e) {
            return ResponseHelper::errorException($e);
        }
    }

    public function logout()
    {
        $user = Auth::user();
        DB::beginTransaction();
        try {
            $result = $this->service->logout($user);
            if (!$result) {
                throw new \Exception('Logout failed.', 500);
            }
            DB::commit();
            return ResponseHelper::success('Logout success', []);
        } catch (\Throwable $e) {
            DB::rollBack();
            return ResponseHelper::errorException($e);
        }
    }
}


