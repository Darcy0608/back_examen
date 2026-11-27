<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ejemplar;
use App\Models\Libro;

class EjemplarController extends Controller
{
    public function index(){
        // Consulta todos los registros 
        $ejemplares = Ejemplar::all();

        return response()->json($ejemplares);
    }



    // Muestra el formulario para crear un ejemplar nuevo/a
    // Cargando los modulos
    public function create() {
        $ejemplar = Ejemplar::all();

        return view('ejemplar.create', compact('libro'));
    }

     

    // Almacena un nuevo ejempalr en la base de datos
    public function store(Request $request){

        $ejemplar = Ejemplar::create($request->all());
        // Redirige al index enviando el mensaje de exito para la alerta flotante
        return response()->json([
            'message' => '¡Ejemplar creado con éxito!', 
            'data' => $ejemplar]);
    }


    // Muestra los detalles de un ejemplar en especifico
    public function show (int $id){ 
        
        //Cargamos el ejemplar junto con su libro
        $ejemplar = Ejemplar::with(['libro'])->findOrFail($id);

        return response()->json($ejemplar);
    }



    // Muestra el formulario para editar un ejemplar existente
    public function edit(Ejemplar $ejemplar){

        //Encuentro el ejemplar
        return response()->json($ejemplar);
    }


    // Actualiza la informacion de un ejemplar en la base de datos
    public function update(Request $request, Ejemplar $ejemplar){
        // Metodo sencillo, ahorra ponerle todo lo que tiene esa tabla
        $ejemplar->update($request->all());

        // Redirige al listado enviando el mensaje de exito para la alerta flotante
        return response()->json($ejemplar);       
    }


    // Elimina un registro de la base de datos
    public function destroy(Ejemplar $ejemplar){

    $ejemplar->delete();

    // Redirige al listado mostrando la alerta de exito correspondiente
    return response()->json($ejemplar);    
    }
}
