<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    //metodos: public, protected, private
    public function inicio(){
        $nombre = $this->getNombre();
        return view('welcome', [
            'nombre' => $nombre
        ]);
    }
//solamente se pueden llamar dentro del controlador, no puede ser llamado desde las rutas
    private function getNombre(){
        return "Anthony";
    }
//es el cual puede heredar los metodos a sus hijos, y que ellos puedan usarlos
    protected function herencia(){
        return "Hola soy el padre";
    }

    public function getUsers(){
        $usuarios = User::all(); //nos crea un std object
        //obtiene todos los usuarios de la tabla user
    }
    
    foreach($usuarios as $usuario){
        $nombre = $usuario->nombre,
        $nombre = $usuario//['nombre'],
    }
}


