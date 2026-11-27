<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    // Mostramos el listado de todos los modulos
    public function index(){
        // Consulta todos los registros 
        $usuarios = Usuario::all();

        return response()->json($usuarios);
    }



    // Muestra el formulario para crear un modulo nuevo
    public function create(){
        return view('usuario.create');
    }

     

    // Almacena un nuevo registro de modulo en la base de datos
    public function store(Request $request){

        $usuario = Usuario::create($request->all());

        // Redirige al listado enviando el mensaje de exito para la alerta flotante
        return response()->json([
            'message' => '¡Usuario creado con éxito!', 
            'data' => $usuario]);
    }



    // Muestra los detalles de un modulo en especifico
    public function show (Usuario $usuario){
        
        return response()->json($usuario);
    }



    // Muestra el formulario para editar un usuario existente
    public function edit(Usuario $usuario){

        //Encuentro el usuario
        return response()->json($usuario);
    }


    // Actualiza la informacion en la base de datos
    public function update(Request $request, Usuario $usuario){
        
        $usuario->nombre = $request->nombre;
        $usuario->cedula = $request->cedula;
        $usuario->correo = $request->correo;
        $usuario->celular = $request->celular;
        $usuario->save();

        // Redirige al listado enviando el mensaje de exito para la alerta flotante
        return response()->json([
            'message' => '¡Usuario actualizado correctamente!', 
            'data' => $usuario]);
    }


    // Elimina un registro de la base de datos
    public function destroy(Usuario $usuario){

    $usuario->delete();

    // Redirige al listado mostrando la alerta de exito correspondiente
    return response()->json([
        'message' => '¡Usuario eliminado correctamente!
        ']);    
    }
}
