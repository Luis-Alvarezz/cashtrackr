<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SignupRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function index() 
    {
       return view('auth.register');
    }

    // ! Metodo y convencion de nombre cuando un usuario llena un formulario y lo envia al servidor 
    public function store(SignupRequest $request) // * Request es lo que el usuario está enviando desde la vista
    {
        // * Recuperar datos ingresados de un formulario cuando son pocos campos:
        // $name = $request->input('name'); // 'name' es el atributo name que esta en la plantilla blade
        // $email = $request->input('email');

        // * Validar datos en servidor recibido del cliente, Laravel corta la ejecucion de codigo siguiente si NO pasa la validacion
        $data = $request->validated();

        // * Almacenar en la base de datos
        $user = User::create($data); // * Equivalente a tener en SQL -> INSERT INTO users data...

        // * Llamando al EVENTO creado en el Modelo
        event(new Registered($user)); // * Requerimos de instancia del USUARIO para que entre el Modelo (User.php) y ejecute el método sendEmailVerificationNotification()
    }
}
