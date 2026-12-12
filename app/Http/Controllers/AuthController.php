<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Exibir a página de login
    public function showLogin(){
        return view('auth/login');
    }

    // Exibir a página de registro
    public function showRegister(){
        return view('auth/register');
    }

    // Processar o registro do usuário
    public function store(Request $request){
        // 1. Validar os dados recebidos
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // 2. Criar o usuário no banco de dados
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // 3. Autenticar o usuário recém-cadastrado
        Auth::login($user);

        // 4. Renovar a sessão por segurança
        $request->session()->regenerate();

        // 5. Redirecionar para a página inicial''
        return redirect()->route('login')
            ->with('success', 'Cadastro realizado com sucesso! Faça login para continuar.');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors([
                'email' => 'O e-mail ou a senha estão incorretos.',
            ])
            ->onlyInput('email');
    }

    public function logout()
    {
        Auth::logout();    
    }
}
