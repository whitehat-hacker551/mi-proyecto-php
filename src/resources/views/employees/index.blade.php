<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados</title>
    <link rel="stylesheet" href="{{ asset('assets/css/employeesTable.css') }}">
</head>
<body>
     <h1>Lista de Empleados</h1>

    @if ($employees->isEmpty())
    <p>No hay empleados que cumplan el criterio.</p>
    @else
    <table>
            <caption>Total de registros listados: {{ $employees->count() }}</caption>
            <tr>
                <th>ID</th>
                <th>Apellidos</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Fecha de contratación</th>
            </tr>
        
        
            @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->emp_id }}</td>
                <td>{{ $employee->emp_lastname }}</td>
                <td>{{ $employee->emp_firstname }}</td>
                <td>{{ $employee->emp_birth_date->age }}</td>
                <td>{{ $employee->emp_hire_date->format('Y-m-d') }}</td>
            </tr>
            
            @endforeach

    </table>
    @endif
</body>
</html>