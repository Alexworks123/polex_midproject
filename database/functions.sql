DELIMITER $$

CREATE FUNCTION fn_get_parts_total(p_job_id INT)
RETURNS DECIMAL(10,2)
NOT DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE total_cost DECIMAL(10,2);

    SELECT COALESCE(SUM(quantity * unit_cost), 0)
    INTO total_cost
    FROM job_parts
    WHERE job_id = p_job_id;

    RETURN total_cost;
END$$

DELIMITER ;