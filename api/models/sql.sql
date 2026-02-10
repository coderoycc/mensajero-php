-- 1. Tabla de Usuarios
CREATE TABLE [user] (
    id INT IDENTITY(1,1) PRIMARY KEY,
    fullName VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    isDeleted BIT DEFAULT 0,
    cellphone VARCHAR(20),
    createdAt DATETIME DEFAULT GETDATE()
);

-- 2. Tabla de Contactos
CREATE TABLE contact (
    id INT IDENTITY(1,1) PRIMARY KEY,
    fullName VARCHAR(100) NOT NULL,
    cellphone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    isDeleted BIT DEFAULT 0,
    createdBy INT NOT NULL, 
    createdAt DATETIME DEFAULT GETDATE(),
    CONSTRAINT fk_contact_user FOREIGN KEY (createdBy) REFERENCES [user](id)
);

-- 3. Tabla Intermedia (Relación Muchos a Muchos)
CREATE TABLE userContact (
    userId INT NOT NULL,
    contactId INT NOT NULL,
    updatedAt DATETIME DEFAULT GETDATE(),
    PRIMARY KEY (userId, contactId),
    CONSTRAINT fk_uc_user FOREIGN KEY (userId) REFERENCES [user](id),
    CONSTRAINT fk_uc_contact FOREIGN KEY (contactId) REFERENCES contact(id)
);

-- 4. Tabla de Mensajes
CREATE TABLE message (
    id INT IDENTITY(1,1) PRIMARY KEY,
    content TEXT NOT NULL,
    scheduledDate DATETIME NOT NULL,
    
    -- Estado: 'PENDIENTE', 'ENVIADO', 'FALLIDO', 'CANCELADO'
    status VARCHAR(20) DEFAULT 'PENDIENTE', 
    sentAt DATETIME NULL,
    
    -- Lógica de Recordatorio
    reminderAt DATETIME NULL, 
    isReminderSent BIT DEFAULT 0,
    
    -- Relaciones
    userId INT NOT NULL,
    contactId INT NOT NULL,
    createdAt DATETIME DEFAULT GETDATE(),
    
    CONSTRAINT fk_message_user FOREIGN KEY (userId) REFERENCES [user](id),
    CONSTRAINT fk_message_contact FOREIGN KEY (contactId) REFERENCES contact(id),
    -- Restricción para asegurar estados válidos
    CONSTRAINT chk_message_status CHECK (status IN ('PENDIENTE', 'ENVIADO', 'FALLIDO'))
);
