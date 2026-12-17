<?php

use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\NoteController;

Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');
Route::get('/create', [UserController::class, 'create'])->name('user.create');
Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');

Route::get('/employees/by-id',[EmployeeController::class,'filterById'])->name('employees.byId');
Route::get('/employees/by-lastname',[EmployeeController::class,'filterByLastName'])->name('employees.byLastName');
Route::get('/employees/filter-letter',[EmployeeController::class,'filterByLastNameStartsWith'])->name('employees.starts');
Route::get('/employees/filter-year',[EmployeeController::class,'filterByBornIn'])->name('employees.born');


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



Route::get('/usuario/{id}/nota/{nota_id}', function ($id, $nota_id) {
    
return "Usuario $id - Nota $nota_id";
});

Route::get('/note', [NoteController::class, 'index'])->name('note.index');
Route::get('/note/create', [NoteController::class, 'create'])->name('note.create');
Route::get('/note/{id}', [NoteController::class, 'show'])->name('note.show');
Route::post('/note/store', [NoteController::class, 'store'])->name('note.store');
Route::get('/note/edit/{note}', [NoteController::class, 'edit'])->name('note.edit');
Route::put('/note/update/{note}', [NoteController::class, 'update'])->name('note.update');
Route::delete('/note/destroy/{note}', [NoteController::class, 'destroy'])->name('note.destroy');

Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');

Route::get('/recursos/create/{id}', [
        RecursoController::class, 'createForUser'
        ])->name('recursos.createForUser');

Route::get('/usersWithResources', [
                UserController::class, 'usersWithResources'
                ])->name('users.withResources');
