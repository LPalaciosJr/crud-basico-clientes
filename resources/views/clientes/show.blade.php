@extends('layouts.app')

@section('title', 'Detalles del Cliente')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-user"></i> Detalles del Cliente</h2>
            <div>
                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>

        <!-- Información del cliente -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información Personal</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>ID:</strong></td>
                                <td>{{ $cliente->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Nombre:</strong></td>
                                <td>{{ $cliente->nombre }}</td>
                            </tr>
                            <tr>
                                <td><strong>Correo:</strong></td>
                                <td>
                                    <a href="mailto:{{ $cliente->correo }}">{{ $cliente->correo }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Teléfono:</strong></td>
                                <td>
                                    <a href="tel:{{ $cliente->telefono }}">{{ $cliente->telefono_formateado }}</a>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Estado:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $cliente->estado == 'Activo' ? 'success' : 'secondary' }}">
                                        {{ $cliente->estado }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Fecha de Registro:</strong></td>
                                <td>{{ $cliente->fecha_registro->format('d/m/Y H:i') }}</td>
                            </tr>
                            @if($cliente->fecha_modificacion)
                            <tr>
                                <td><strong>Última Modificación:</strong></td>
                                <td>{{ $cliente->fecha_modificacion->format('d/m/Y H:i') }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-12">
                        <strong>Dirección:</strong>
                        <p class="mt-2">{{ $cliente->direccion }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Acciones rápidas -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Acciones</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <a href="mailto:{{ $cliente->correo }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-envelope"></i> Enviar Email
                        </a>
                    </div>
                    <div class="col-md-4 mb-2">
                        <a href="tel:{{ $cliente->telefono }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-phone"></i> Llamar
                        </a>
                    </div>
                    <div class="col-md-4 mb-2">
                        <button class="btn btn-outline-danger w-100 delete-cliente" 
                                data-id="{{ $cliente->id }}" 
                                data-nombre="{{ $cliente->nombre }}">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </div>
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
                    // Redirigir a la lista después de un breve delay
                    setTimeout(() => {
                        window.location.href = '{{ route("clientes.index") }}';
                    }, 1500);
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