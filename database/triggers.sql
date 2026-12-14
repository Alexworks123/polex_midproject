DELIMITER $$

CREATE TRIGGER trg_validate_service_job
BEFORE INSERT ON service_jobs
FOR EACH ROW
BEGIN
    IF NEW.odometer < 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Odometer cannot be negative';
    END IF;
END$$

DELIMITER ;