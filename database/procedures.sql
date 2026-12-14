DELIMITER $$

CREATE PROCEDURE sp_get_all_service_jobs()
BEGIN
    SELECT
        sj.job_id,
        v.plate_number,
        v.make,
        v.model,
        m.name AS mechanic_name,
        sj.service_type,
        sj.service_date,
        sj.status
    FROM service_jobs sj
    INNER JOIN vehicles v
        ON sj.vehicle_id = v.vehicle_id
    LEFT JOIN mechanics m
        ON sj.mechanic_id = m.mechanic_id;
END$$

DELIMITER ;