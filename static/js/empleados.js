// pintar tabla al cargar la pagina jquery
$(document).ready(function(){
    cargarTablaEmpleados();
    console.log("Pagina de empleados cargada");
});

// funcion para cargar la tabla de empleados
function cargarTablaEmpleados(){
    $.ajax({
        url: 'http://localhost/EMPRESA/index.php/Empleados/viewAll',
        type: 'GET',
        dataType: 'json',
        success: function(data){
            var tabla = $('#tablaEmpleados tbody');
            tabla.empty(); // Limpiar la tabla antes de llenarla
            $.each(data, function(index, empleado){
                var fila = 
                    '<tr>' +
                        '<td>' + empleado.id + '</td>' +
                        '<td>' + empleado.nombre + ' ' + empleado.apellido + '</td>' +
                        '<td>' + empleado.telefono + '</td>' +
                        '<td>' + empleado.correo + '</td>' +
                        '<td>' + empleado.puesto + '</td>' +
                        '<td>' + empleado.salario + '</td>' +
                        // botones de acciones
                        '<td>' +
                            '<button class="btn btn-sm btn-primary mr-2">Editar</button>' +
                            '<button class="btn btn-sm btn-danger">Eliminar</button>' +
                        '</td>' +
                    '</tr>';
                tabla.append(fila);
            });
        },
        error: function(){
            alert('Error al cargar los empleados.');
        }
    }); 
}  

function editarEmpleado(id){
    

}

function eliminarEmpleado(id){
    // Lógica para eliminar empleado
    console.log("Eliminar empleado con ID: " + id);
}