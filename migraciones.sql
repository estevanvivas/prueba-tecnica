-- ============================================================================
-- MIGRACIÓN H-6568: Asignar proceso/sede de origen al hallazgo
-- ============================================================================
-- La columna se deja NULL-able a nivel de esquema para no romper los
-- registros ya existentes en la tabla (no se cuenta con el dato real de
-- origen para hallazgos creados antes de esta migración). La obligatoriedad
-- del campo para hallazgos NUEVOS se valida en la capa de aplicación, no en
-- la base de datos.
-- ============================================================================

ALTER TABLE Hallazgo
    ADD COLUMN id_proceso_origen INT AFTER fecha_actualizacion,
    ADD FOREIGN KEY (id_proceso_origen) REFERENCES Proceso(id);


-- ============================================================================
-- MIGRACIÓN H-XXXX: Permitir la creación de hallazgos desde resultados de auditoría
-- ============================================================================
-- Se agrega la referencia opcional al resultado de una prueba de auditoría
-- para permitir la trazabilidad de los hallazgos originados durante la
-- ejecución de una auditoría. Esta relación evita la duplicidad de información,
-- ya que el Hallazgo conserva un vínculo con el ResultadoPrueba donde fue
-- identificado, permitiendo conocer su contexto (auditoría, tarea y prueba)
-- sin replicar dichos datos.
ALTER TABLE Hallazgo
    ADD COLUMN id_resultado_prueba INT NULL,
    ADD CONSTRAINT FOREIGN KEY (id_resultado_prueba) REFERENCES ResultadoPrueba(id);