<?php
$curso = "calidad de software";
$categoria = "Ingenieria de software";
$post = "laravel";
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    //return "hola desde la pagina de inicio";
});

Route::get('/contacto', function () {
    return "hola desde la pagina de contacto";
});


Route::get('/curso/informacion', function () {
    return "Aqui podras encontrar toda la informacion de la pagina web";
})->name('curso.informacion');

//ruta con parametros
/*Route::get('/cursos/{curso}/{categoria}', function ($curso, $categoria = null) {
    if($categoria){
        return "Bienvenido al curso: $curso de la categoria: $categoria";
    }else{
        return "Bienvenido al curso: $curso";
    }
    });*/

//ruta con expresiones regulares usando whereAlpha
/*Route::get('/cursos/{curso}', function (&$curso) {
    return "Bienvenido al curso: $curso";
})->whereAlpha('curso');*/
    
//ruta con expresiones regulares usando where
/*Route::get('/cursos/{curso}', function (&$curso) {
    return "Bienvenido al curso: $curso";
})->where('curso');*/

//ruta con whereIn
/*Route::get('/cursos/{curso}', function (&$curso) {
    return "Bienvenido al curso: $curso";
})->whereIn('curso', ['php', 'laravel', 'vue']);*/

Route::get('/cursos/{id}', function ($id) {
    return "Bienvenido al curso con ID: $id";
})->name('curso.show');

Route::get('/posts', function () {
    return "hola desde la pagina de posts";
});

Route::get('/posts/create', function () {
    return "Hola esta es la ruta para crear posts";
});

Route::get('/posts/guardar', function () {
    return "Aqui se procedera a guardar el formulario del post";
});

Route::get('/posts/{post}', function ($post) {
    return "Aqui se mostrara el post: $post";
});

Route::get('/posts/{post}/edit', function ($post) {
    return "Aqui se mostarta el formulario para editar el post: $post";
});

//ruta para actualizar el post
Route::get('/posts/{post}/update', function ($post) {
    return "aqui se mostrata el formulario actualizado: $post";
});

//ruta para eliminar el post
Route::get('/posts/{post}/delete', function ($post) {
    return "aqui se mostratel el formulario para eliminar el post: $post";
});






