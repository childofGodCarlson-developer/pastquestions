-- Update payments table for FAPSHI integration
USE pastquestions_db;

ALTER TABLE payments 
ADD COLUMN phone_number VARCHAR(20) AFTER transaction_id,
ADD COLUMN payer_name VARCHAR(255) AFTER phone_number,
ADD COLUMN fapshi_reference VARCHAR(255) AFTER payer_name;

-- Add index for faster lookups
CREATE INDEX idx_status ON payments(status);
CREATE INDEX idx_user_status ON payments(user_id, status);
