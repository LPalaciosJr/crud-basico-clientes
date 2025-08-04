@extends('layouts.app')

@section('title', 'Lista de Clientes')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-users"></i> Clientes Activos</h2>
            <a href="{{ route('clientes.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Nuevo Cliente
            </a>
        </div>

        <!-- Alertas -->
        <div id="alert-container"></div>

        <!-- Tabla de clientes -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Dirección</th>
                                <th>Estado</th>
                                <th>Fecha Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clientes as $cliente)
                            <tr>
                                <td>{{ $cliente->id }}</td>
                                <td>{{ $cliente->nombre }}</td>
                                <td>{{ $cliente->correo }}</td>
                                <td>{{ $cliente->telefono_formateado }}</td>
                                <td>{{ Str::limit($cliente->direccion, 30) }}</td>
                                <td>
                                    <span class="badge bg-{{ $cliente->estado == 'Activo' ? 'success' : 'secondary' }}">
                                        {{ $cliente->estado }}
                                    </span>
                                </td>
                                <td>{{ $cliente->fecha_registro->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-sm btn-info btn-action" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-warning btn-action" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger btn-action delete-cliente" 
                                            data-id="{{ $cliente->id }}" 
                                            data-nombre="{{ $cliente->nombre }}"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    <i class="fas fa-info-circle"></i> No hay clientes registrados
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación para eliminar -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro de que desea eliminar al cliente <strong id="cliente-nombre"></strong>?</p>
                <p class="text-danger">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirm-delete">Eliminar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Función para mostrar alertas con SweetAlert2
    function showAlert(message, type = 'success') {
        Swal.fire({
            icon: type,
            title: (type === 'success') ? '¡Éxito!' : (type === 'error' ? 'Error' : 'Aviso'),
            text: message,
            timer: 2500,
            showConfirmButton: false
        });
    }

    // Manejar eliminación de clientes
    let clienteIdToDelete = null;
    
    $('.delete-cliente').click(function() {
        const id = $(this).data('id');
        const nombre = $(this).data('nombre');
        
        clienteIdToDelete = id;
        $('#cliente-nombre').text(nombre);
        $('#deleteModal').modal('show');
    });
    
    $('#confirm-delete').click(function() {
        if (!clienteIdToDelete) return;
        
        $.ajax({
            url: `/clientes/${clienteIdToDelete}`,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showAlert(response.message, 'success');
                    // Recargar la página después de un breve delay
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert(response.message, 'danger');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showAlert(response?.message || 'Error al eliminar el cliente', 'danger');
            }
        });
        
        $('#deleteModal').modal('hide');
    });
});
</script>
@endsection 