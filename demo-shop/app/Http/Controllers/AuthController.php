<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Logging\LoggingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Контроллер аутентификации.
 */
class AuthController extends Controller
{
    public function __construct(
        private readonly LoggingService $logger,
    ) {}
    /**
     * Возвращает страницу входа в систему.
     *
     * @return Response
     */
    public function loginForm(): Response
    {
        $this->logger->info('AuthController: viewing login form');
        return Inertia::render('Auth/Login');
    }

    /**
     * Обрабатывает попытку входа в систему.
     *
     * @param  Request $request Входящий HTTP-запрос с email и password.
     *
     * @return RedirectResponse
     */
    public function login(Request $request): RedirectResponse
    {
        $email = $request->input('email');
        $this->logger->info('AuthController: login attempt', ['email' => $email]);

        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $this->logger->info('AuthController: login successful', ['email' => $email]);
            return redirect('/', 303);
        }

        $this->logger->warning('AuthController: login failed', ['email' => $email]);
        return back()->withErrors(['email' => 'Логин или пароль неверны, или пользователь с такой почтой не существует.']);
    }

    /**
     * Возвращает страницу регистрации нового пользователя.
     *
     * @return Response
     */
    public function registerForm(): Response
    {
        $this->logger->info('AuthController: viewing register form');
        return Inertia::render('Auth/Register');
    }

    /**
     * Обрабатывает регистрацию нового пользователя.
     *
     * @param  Request $request Входящий HTTP-запрос с name, email, password, password_confirmation.
     *
     * @return RedirectResponse
     */
    public function register(Request $request): RedirectResponse
    {
        $email = $request->input('email');
        $this->logger->info('AuthController: registration attempt', ['email' => $email]);

        try {
            $data = $request->validate([
                'name'                  => ['required', 'string', 'max:255'],
                'email'                 => ['required', 'email', 'unique:users'],
                'password'              => ['required', 'min:8', 'confirmed'],
            ]);

            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => $data['password'],
            ]);

            Auth::login($user);
            $request->session()->regenerate();

            $this->logger->info('AuthController: registration successful', ['email' => $email, 'user_id' => $user->id]);
        } catch (\Throwable $e) {
            $this->logger->error('AuthController: registration failed', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }

        return redirect('/', 303);
    }

    /**
     * Обрабатывает выход пользователя из системы.
     *
     * @param  Request $request Входящий HTTP-запрос.
     *
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        $userId = $request->user()?->id;
        $this->logger->info('AuthController: logout attempt', ['user_id' => $userId]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $this->logger->info('AuthController: logout successful', ['user_id' => $userId]);
        return redirect('/');
    }
}
