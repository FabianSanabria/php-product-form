-- ============================================================
--  BASE DE DATOS: formulario_producto (PostgreSQL)
-- ============================================================
 
-- Ejecutar conectado al servidor, luego crear la BD desde pgAdmin
-- o con: createdb -U postgres formulario_producto
 
-- ============================================================
--  Tablas
-- ============================================================
 
CREATE TABLE IF NOT EXISTS bodegas (
  id     SERIAL PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL
);
 
CREATE TABLE IF NOT EXISTS sucursales (
  id        SERIAL PRIMARY KEY,
  bodega_id INT NOT NULL REFERENCES bodegas(id) ON DELETE CASCADE,
  nombre    VARCHAR(100) NOT NULL
);
 
CREATE TABLE IF NOT EXISTS monedas (
  id     SERIAL PRIMARY KEY,
  codigo VARCHAR(10)  NOT NULL,
  nombre VARCHAR(50)  NOT NULL
);
 
CREATE TABLE IF NOT EXISTS materiales (
  id     SERIAL PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL
);
 
CREATE TABLE IF NOT EXISTS productos (
  id          SERIAL PRIMARY KEY,
  codigo      VARCHAR(15)    NOT NULL UNIQUE,
  nombre      VARCHAR(50)    NOT NULL,
  bodega_id   INT            NOT NULL REFERENCES bodegas(id),
  sucursal_id INT            NOT NULL REFERENCES sucursales(id),
  moneda_id   INT            NOT NULL REFERENCES monedas(id),
  precio      NUMERIC(15,2)  NOT NULL,
  descripcion TEXT           NOT NULL,
  created_at  TIMESTAMP      NOT NULL DEFAULT NOW()
);
 
CREATE TABLE IF NOT EXISTS producto_material (
  producto_id INT NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
  material_id INT NOT NULL REFERENCES materiales(id),
  PRIMARY KEY (producto_id, material_id)
);
 
-- ============================================================
--  Datos iniciales
-- ============================================================
 
INSERT INTO bodegas (nombre) VALUES ('Bodega 1'), ('Bodega 2'), ('Bodega 3');
 
INSERT INTO sucursales (bodega_id, nombre) VALUES
  (1, 'Sucursal 1'), (1, 'Sucursal 2'),
  (2, 'Sucursal 3'), (2, 'Sucursal 4'),
  (3, 'Sucursal 5');
 
INSERT INTO monedas (codigo, nombre) VALUES
  ('CLP', 'PESO CHILENO'),
  ('USD', 'DÓLAR'),
  ('EUR', 'EURO'),
  ('UF',  'UNIDAD DE FOMENTO');
 
INSERT INTO materiales (nombre) VALUES
  ('Plástico'), ('Metal'), ('Madera'), ('Vidrio'), ('Textil');