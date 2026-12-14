<?php

use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;
use App\Http\Controllers\NoteController;


Route::view('/', 'landing.index')->name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

Route::get('/crear-empleado', function () {
    $employee = new Employee();
    $employee->emp_id = 11;
    $employee->emp_firstname = 'David Gabriel';
    $employee->emp_lastname = 'Calinescu';
    $employee->emp_birth_date='1992-05-14';
    $employee->emp_hire_date='2024-09-01';
    $employee->salary=3200.59;
    $employee->save();
    return 'Empleado creado';
});

Route::get('/eliminar-empleado', function () {
    $employee = Employee::first(); // Suponiendo que es el primer empleado creado
    /** $employee = Employee::find(3); Si queremos acceder a un ID concreto */
    if ($employee) {
        $employee->delete();
        return 'Empleado eliminado con éxito';
    }
    return 'No hay empleados para eliminar';
});

Route::get('/nota/{id}', function ($id) {
    
return "Mostrando la nota con ID: $id";
});

Route::get('/usuario/{id}/nota/{nota_id}', function ($id, $nota_id) {
    
return "Usuario $id - Nota $nota_id";
});

Route::get('/note/{id}', [NoteController::class, 'show'])->name('note.show');



Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();
    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    $note = Note::first(); // Suponiendo que es la primera nota creada
    /** $note = Note::find(3); Si queremos acceder a un ID concreto */
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});