-- =============================================
-- PROCEDIMIENTOS ALMACENADOS PARA CLIENTES
-- Nauffar Germany Doors and Windows
-- =============================================

-- Procedimiento para insertar cliente (MEJORADO)
CREATE PROCEDURE InsertarCliente
    @Nombre VARCHAR(100),
    @Correo VARCHAR(50),
    @Telefono VARCHAR(20),
    @Direccion VARCHAR(200),
    @Estado VARCHAR(10) = 'Activo'
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRY
        -- Validar que el correo no exista
        IF EXISTS (SELECT 1 FROM Clientes WHERE Correo = @Correo)
        BEGIN
            RAISERROR('El correo electrónico ya está registrado.', 16, 1);
            RETURN;
        END
        
        -- Validar formato de correo
        IF @Correo NOT LIKE '%_@__%.__%'
        BEGIN
            RAISERROR('El formato del correo electrónico no es válido.', 16, 1);
            RETURN;
        END
        
        -- Validar que el teléfono no esté vacío
        IF LEN(TRIM(@Telefono)) = 0
        BEGIN
            RAISERROR('El teléfono es obligatorio.', 16, 1);
            RETURN;
        END
        
        -- Validar estado
        IF @Estado NOT IN ('Activo', 'Inactivo')
        BEGIN
            SET @Estado = 'Activo';
        END
        
        -- Insertar cliente
        INSERT INTO Clientes (Nombre, Correo, Telefono, Direccion, Estado, FechaRegistro)
        VALUES (@Nombre, @Correo, @Telefono, @Direccion, @Estado, GETDATE());
        
        -- Retornar éxito
        SELECT 
            'Cliente creado exitosamente.' AS Mensaje,
            SCOPE_IDENTITY() AS ClienteId;
            
    END TRY
    BEGIN CATCH
        DECLARE @ErrorMessage NVARCHAR(4000) = ERROR_MESSAGE();
        DECLARE @ErrorSeverity INT = ERROR_SEVERITY();
        DECLARE @ErrorState INT = ERROR_STATE();
        
        RAISERROR(@ErrorMessage, @ErrorSeverity, @ErrorState);
    END CATCH
END
GO

-- Procedimiento para actualizar cliente
CREATE PROCEDURE ActualizarCliente
    @Id INT,
    @Nombre VARCHAR(100),
    @Correo VARCHAR(50),
    @Telefono VARCHAR(20),
    @Direccion VARCHAR(200),
    @Estado VARCHAR(10)
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRY
        -- Validar que el cliente existe
        IF NOT EXISTS (SELECT 1 FROM Clientes WHERE Id = @Id)
        BEGIN
            RAISERROR('El cliente no existe.', 16, 1);
            RETURN;
        END
        
        -- Validar que el correo no exista en otro cliente
        IF EXISTS (SELECT 1 FROM Clientes WHERE Correo = @Correo AND Id != @Id)
        BEGIN
            RAISERROR('El correo electrónico ya está registrado por otro cliente.', 16, 1);
            RETURN;
        END
        
        -- Validar formato de correo
        IF @Correo NOT LIKE '%_@__%.__%'
        BEGIN
            RAISERROR('El formato del correo electrónico no es válido.', 16, 1);
            RETURN;
        END
        
        -- Validar que el teléfono no esté vacío
        IF LEN(TRIM(@Telefono)) = 0
        BEGIN
            RAISERROR('El teléfono es obligatorio.', 16, 1);
            RETURN;
        END
        
        -- Validar estado
        IF @Estado NOT IN ('Activo', 'Inactivo')
        BEGIN
            RAISERROR('El estado debe ser Activo o Inactivo.', 16, 1);
            RETURN;
        END
        
        -- Actualizar cliente
        UPDATE Clientes 
        SET 
            Nombre = @Nombre,
            Correo = @Correo,
            Telefono = @Telefono,
            Direccion = @Direccion,
            Estado = @Estado,
            FechaModificacion = GETDATE()
        WHERE Id = @Id;
        
        -- Retornar éxito
        SELECT 'Cliente actualizado exitosamente.' AS Mensaje;
            
    END TRY
    BEGIN CATCH
        DECLARE @ErrorMessage NVARCHAR(4000) = ERROR_MESSAGE();
        DECLARE @ErrorSeverity INT = ERROR_SEVERITY();
        DECLARE @ErrorState INT = ERROR_STATE();
        
        RAISERROR(@ErrorMessage, @ErrorSeverity, @ErrorState);
    END CATCH
END
GO

-- Procedimiento para obtener clientes activos
CREATE PROCEDURE ObtenerClientesActivos
AS
BEGIN
    SET NOCOUNT ON;
    
    SELECT 
        Id,
        Nombre,
        Correo,
        Telefono
    FROM Clientes 
    WHERE Estado = 'Activo'
    ORDER BY FechaRegistro DESC;
END
GO

-- Procedimiento para eliminar cliente
CREATE PROCEDURE EliminarCliente
    @Id INT
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRY
        -- Validar que el cliente existe
        IF NOT EXISTS (SELECT 1 FROM Clientes WHERE Id = @Id)
        BEGIN
            RAISERROR('El cliente no existe.', 16, 1);
            RETURN;
        END
        
        -- Eliminar cliente
        DELETE FROM Clientes WHERE Id = @Id;
        
        -- Retornar éxito
        SELECT 'Cliente eliminado exitosamente.' AS Mensaje;
            
    END TRY
    BEGIN CATCH
        DECLARE @ErrorMessage NVARCHAR(4000) = ERROR_MESSAGE();
        DECLARE @ErrorSeverity INT = ERROR_SEVERITY();
        DECLARE @ErrorState INT = ERROR_STATE();
        
        RAISERROR(@ErrorMessage, @ErrorSeverity, @ErrorState);
    END CATCH
END
GO

-- Procedimiento para buscar clientes por nombre o correo
CREATE PROCEDURE BuscarClientes
    @Busqueda VARCHAR(100)
AS
BEGIN
    SET NOCOUNT ON;
    
    SELECT 
        Id,
        Nombre,
        Correo,
        Telefono,
        Direccion,
        Estado,
        FechaRegistro
    FROM Clientes 
    WHERE 
        Nombre LIKE '%' + @Busqueda + '%' OR
        Correo LIKE '%' + @Busqueda + '%'
    ORDER BY FechaRegistro DESC;
END
GO

-- =============================================
-- EJEMPLOS DE USO
-- =============================================

-- Ejemplo 1: Insertar un nuevo cliente
-- EXEC InsertarCliente 'Juan Pérez', 'juan.perez@email.com', '5551234567', 'Calle Principal 123', 'Activo';

-- Ejemplo 2: Actualizar un cliente existente
-- EXEC ActualizarCliente 1, 'Juan Pérez Actualizado', 'juan.perez@email.com', '5551234567', 'Nueva Dirección 456', 'Activo';

-- Ejemplo 3: Obtener todos los clientes activos
-- EXEC ObtenerClientesActivos;

-- Ejemplo 4: Eliminar un cliente
-- EXEC EliminarCliente 1;

-- Ejemplo 5: Buscar clientes
-- EXEC BuscarClientes 'Juan';

-- =============================================
-- CONSULTA SOLICITADA EN LA PRUEBA TÉCNICA
-- =============================================

-- Consulta que muestre Id, Nombre, Correo, Teléfono
-- Solo clientes activos
-- Ordenados por FechaRegistro descendente
SELECT 
    Id,
    Nombre,
    Correo,
    Telefono
FROM Clientes 
WHERE Estado = 'Activo'
ORDER BY FechaRegistro DESC; 