@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-user-edit"></i> Editar Cliente</h2>
            <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>

        <!-- Alertas -->
        <div id="alert-container"></div>

        <!-- Formulario -->
        <div class="card form-container">
            <div class="card-header">
                <h5 class="mb-0">Información del Cliente</h5>
            </div>
            <div class="card-body">
                <form id="cliente-form">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $cliente->nombre }}" required>
                            <div class="invalid-feedback" id="nombre-error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="correo" class="form-label">Correo Electrónico *</label>
                            <input type="email" class="form-control" id="correo" name="correo" value="{{ $cliente->correo }}" required>
                            <div class="invalid-feedback" id="correo-error"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono *</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" value="{{ $cliente->telefono_formateado }}" required>
                            <div class="invalid-feedback" id="telefono-error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="estado" class="form-label">Estado *</label>
                            <select class="form-select" id="estado" name="estado" required>
                                <option value="">Seleccionar estado</option>
                                @foreach($estados as $estado)
                                    <option value="{{ $estado }}" {{ $cliente->estado == $estado ? 'selected' : '' }}>
                                        {{ $estado }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="estado-error"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección *</label>
                        <textarea class="form-control" id="direccion" name="direccion" rows="3" required>{{ $cliente->direccion }}</textarea>
                        <div class="invalid-feedback" id="direccion-error"></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <strong>Fecha de Registro:</strong> {{ $cliente->fecha_registro->format('d/m/Y H:i') }}
                            </small>
                        </div>
                        @if($cliente->fecha_modificacion)
                        <div class="col-md-6">
                            <small class="text-muted">
                                <strong>Última Modificación:</strong> {{ $cliente->fecha_modificacion->format('d/m/Y H:i') }}
                            </small>
                        </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning" id="btn-actualizar">
                            <i class="fas fa-save"></i> Actualizar Cliente
                        </button>
                    </div>
                </form>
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

    // Función para limpiar errores
    function clearErrors() {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
    }

    // Función para mostrar errores
    function showErrors(errors) {
        clearErrors();
        $.each(errors, function(field, messages) {
            const input = $(`[name="${field}"]`);
            const errorDiv = $(`#${field}-error`);
            
            input.addClass('is-invalid');
            errorDiv.text(messages[0]);
        });
    }

    // Formatear teléfono mientras se escribe
    $('#telefono').on('input', function() {
        let value = $(this).val().replace(/\D/g, '');
        if (value.length > 0) {
            if (value.length <= 3) {
                value = `(${value}`;
            } else if (value.length <= 6) {
                value = `(${value.substring(0, 3)}) ${value.substring(3)}`;
            } else {
                value = `(${value.substring(0, 3)}) ${value.substring(3, 6)}-${value.substring(6, 10)}`;
            }
        }
        $(this).val(value);
    });

    // Manejar envío del formulario
    $('#cliente-form').on('submit', function(e) {
        e.preventDefault();
        
        clearErrors();
        
        const formData = new FormData(this);
        const btnActualizar = $('#btn-actualizar');
        const originalText = btnActualizar.html();
        
        // Deshabilitar botón y mostrar loading
        btnActualizar.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Actualizando...');
        
        $.ajax({
            url: '{{ route("clientes.update", $cliente) }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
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
                if (response && response.errors) {
                    showErrors(response.errors);
                } else {
                    showAlert(response?.message || 'Error al actualizar el cliente', 'danger');
                }
            },
            complete: function() {
                // Restaurar botón
                btnActualizar.prop('disabled', false).html(originalText);
            }
        });
    });
});
</script>
@endsection 