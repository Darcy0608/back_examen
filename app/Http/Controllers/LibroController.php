<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;
use Cloudinary\Cloudinary;

class LibroController extends Controller
{
    public function index(){
        // Consulta todos los registros 
        $libros = Libro::all();

        return response()->json($libros);
    }



    // Muestra el formulario para crear un libro nuevo/a
    // Cargando los libros
    public function create(){
        return view('libro.create');
    }

     

    // Almacena un nuevo libro en la base de datos
    public function store(Request $request){

        // Se validan los campos 
        $request->validate([
            'codigo' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'titulo' => 'required|string|max:255',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Obtenemos la imagen 
        $file = $request->file('imagen');

        $cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => ['secure' => true],
        ]);

        $resultado = $cloudinary->uploadApi()->upload(
            $file->getRealPath(),
            [
                'folder' => 'libros',
                'resource_type' => 'image',
            ]
        );

        // Guardamos los datos del libro
        $libro = Libro::create([
            'codigo' => $request->codigo,
            'editorial' => $request->editorial,
            'autor' => $request->autor,
            'titulo' => $request->titulo,

            'imagen_url' => $resultado['secure_url'],
            'imagen_public_id' => $resultado['public_id'],
        ]);

        // Redirige al index enviando el mensaje de exito para la alerta flotante
        return response()->json([
            'message' => 'Libro creado con éxito!',
            'data' => $libro
        ]);
    }



    // Muestra los detalles de un libro en especifico
    public function show (Libro $libro){
        
        return response()->json($libro);
    }



    // Muestra el formulario para editar un libro existente
    public function edit(Libro $libro){

        //Encuentro el libro
        return response()->json($libro);
    }


    // Actualiza la informacion de un libro en la base de datos
    public function update(Request $request, Libro $libro){
        // Metodo sencillo, ahorra ponerle todo lo que tiene esa tabla
        $libro->update($request->all());

        // Redirige al listado enviando el mensaje de exito para la alerta flotante
        return response()->json($libro);    
       
    }


    // Elimina un registro de la base de datos
    public function destroy(Libro $libro){

    $libro->delete();

    // Redirige al listado mostrando la alerta de exito correspondiente
    return response()->json($libro);    
    }
}
