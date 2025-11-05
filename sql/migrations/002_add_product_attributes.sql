-- Migration 002 : Ajout des attributs produits étendus
-- Date: 2024-01-15

ALTER TABLE products 
ADD COLUMN weight DECIMAL(8,2) DEFAULT 0 AFTER low_stock_threshold,
ADD COLUMN dimensions VARCHAR(100) AFTER weight,
ADD COLUMN is_taxable BOOLEAN DEFAULT TRUE AFTER is_featured,
ADD COLUMN tax_rate DECIMAL(5,2) DEFAULT 0 AFTER is_taxable;

-- Ajout d'index pour les nouvelles colonnes
CREATE INDEX idx_weight ON products(weight);
CREATE INDEX idx_is_taxable ON products(is_taxable);

SELECT 'Migration 002 appliquée - Attributs produits étendus ajoutés' as status;
