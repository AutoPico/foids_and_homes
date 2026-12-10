CREATE DATABASE IF NOT EXISTS pibd
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Usar utf8mb4 y utf8mb4_unicode_ci para que tildes, eñes y caracteres especiales no den problemillas
USE pibd;

-- TABLAS PRINCIPALES

-- PAISES --
CREATE TABLE Paises (
    IdPais INT AUTO_INCREMENT PRIMARY KEY,
    NomPais VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- HOJAS CSS --
CREATE TABLE Estilos (
    IdEstilo INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Descripcion TEXT,
    Fichero VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TIPOS DE ANUNCIO --
CREATE TABLE TiposAnuncios (
    IdTAnuncio SMALLINT AUTO_INCREMENT PRIMARY KEY,
    NomTAnuncio VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TIPOS DE VIVIENDA --
CREATE TABLE TiposViviendas (
    IdTVivienda SMALLINT AUTO_INCREMENT PRIMARY KEY,
    NomTVivienda VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TIPOS DE MENSAJES --
CREATE TABLE TiposMensajes (
    IdTMensaje SMALLINT AUTO_INCREMENT PRIMARY KEY,
    NomTMensaje VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA DE USUARIOS 

CREATE TABLE Usuarios (
    IdUsuario INT AUTO_INCREMENT PRIMARY KEY,
    NomUsuario VARCHAR(15) NOT NULL UNIQUE,
    Clave VARCHAR(255) NOT NULL,       
    Email VARCHAR(254) NOT NULL,           
    Sexo TINYINT NOT NULL,                 
    FNacimiento DATE NOT NULL,             
    Ciudad VARCHAR(100) NOT NULL,          
    Pais INT NOT NULL,                     
    Foto VARCHAR(255),                     
    FRegistro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, 
    Estilo INT NOT NULL,                  
    CONSTRAINT fk_usuarios_pais FOREIGN KEY (Pais) REFERENCES Paises(IdPais),
    CONSTRAINT fk_usuarios_estilo FOREIGN KEY (Estilo) REFERENCES Estilos(IdEstilo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA DE ANUNCIOS

CREATE TABLE Anuncios (
    IdAnuncio INT AUTO_INCREMENT PRIMARY KEY,
    TAnuncio SMALLINT NOT NULL,            
    TVivienda SMALLINT NOT NULL,           
    FPrincipal VARCHAR(255) NOT NULL,      
    Alternativo VARCHAR(255) NOT NULL,     
    Titulo VARCHAR(150) NOT NULL,
    Precio DECIMAL(10,2) NOT NULL,         
    Texto TEXT NOT NULL,
    Ciudad VARCHAR(100) NOT NULL,
    Pais INT NOT NULL,                     
    Superficie DECIMAL(8,2) NOT NULL,      
    NHabitaciones INT NOT NULL,
    NBanyos INT NOT NULL,
    Planta INT NOT NULL,
    Anyo INT NOT NULL,
    FRegistro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, 
    Usuario INT NOT NULL,                  
    CONSTRAINT fk_anuncios_tanuncio FOREIGN KEY (TAnuncio) REFERENCES TiposAnuncios(IdTAnuncio),
    CONSTRAINT fk_anuncios_tvivienda FOREIGN KEY (TVivienda) REFERENCES TiposViviendas(IdTVivienda),
    CONSTRAINT fk_anuncios_pais FOREIGN KEY (Pais) REFERENCES Paises(IdPais),
    CONSTRAINT fk_anuncios_usuario FOREIGN KEY (Usuario) REFERENCES Usuarios(IdUsuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLAS Q DEPENDE DE ANUNCIOS

-- FOTOS --
CREATE TABLE Fotos (
    IdFoto INT AUTO_INCREMENT PRIMARY KEY,
    Titulo VARCHAR(150) NOT NULL,
    Foto VARCHAR(255) NOT NULL,
    Alternativo VARCHAR(255) NOT NULL,
    Anuncio INT NOT NULL,
    CONSTRAINT fk_fotos_anuncio FOREIGN KEY (Anuncio) REFERENCES Anuncios(IdAnuncio)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- SOLICITUDES --
CREATE TABLE Solicitudes (
    IdSolicitud INT AUTO_INCREMENT PRIMARY KEY,
    Anuncio INT NOT NULL,
    Texto VARCHAR(4000) NOT NULL,
    Nombre VARCHAR(200) NOT NULL,
    Email VARCHAR(254) NOT NULL,
    Direccion VARCHAR(255) NOT NULL,
    Telefono VARCHAR(20) NOT NULL,
    Color VARCHAR(50) NOT NULL,
    Copias INT NOT NULL,
    Resolucion INT NOT NULL,
    Fecha DATE NOT NULL,
    IColor TINYINT(1) NOT NULL DEFAULT 0,  -- Booleano mapeado a TINYINT
    IPrecio TINYINT(1) NOT NULL DEFAULT 0, -- Booleano mapeado a TINYINT
    FRegistro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Coste DECIMAL(8,2) NOT NULL,
    CONSTRAINT fk_solicitudes_anuncio FOREIGN KEY (Anuncio) REFERENCES Anuncios(IdAnuncio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- MENSAJES --
CREATE TABLE Mensajes (
    IdMensaje INT AUTO_INCREMENT PRIMARY KEY,
    TMensaje SMALLINT NOT NULL,
    Texto VARCHAR(4000) NOT NULL,
    Anuncio INT NOT NULL,
    UsuOrigen INT NOT NULL,
    UsuDestino INT NOT NULL,
    FRegistro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mensajes_tmensaje FOREIGN KEY (TMensaje) REFERENCES TiposMensajes(IdTMensaje),
    CONSTRAINT fk_mensajes_anuncio FOREIGN KEY (Anuncio) REFERENCES Anuncios(IdAnuncio),
    CONSTRAINT fk_mensajes_origen FOREIGN KEY (UsuOrigen) REFERENCES Usuarios(IdUsuario),
    CONSTRAINT fk_mensajes_destino FOREIGN KEY (UsuDestino) REFERENCES Usuarios(IdUsuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--   CREACION DEL USUARIO

-- Crea el usuario si no existe como wwwdata y de contraseña y "abc" de contraseña
-- Lo de localhost es para que solo pueda conectarse desde el propio servidor, no desde otro equipo (local vaya)
-- Luego le da permisos de SELECT, INSERT, UPDATE y DELETE sobre la base de datos pibd 
CREATE USER IF NOT EXISTS 'wwwdata'@'localhost' IDENTIFIED BY 'abc';
GRANT SELECT, INSERT, UPDATE, DELETE ON pibd.* TO 'wwwdata'@'localhost';
FLUSH PRIVILEGES;