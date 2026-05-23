ALTER TABLE clientes ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT '1234',
ADD COLUMN rol VARCHAR(20) DEFAULT 'usuario'; -- 'admin' o 'usuario'