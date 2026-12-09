USE student_carpool;


-- Student Lift System


CREATE TABLE lifts
(
    lift_id             INT AUTO_INCREMENT,
    driver_id           INT NOT NULL,
    origin              varchar(120) NOT NULL,
    destination         varchar(120) NOT NULL,
    departure_datetime  DATETIME NOT NULL,
    available_seats     INT NOT NULL,
    cost_per_seat       DECIMAL(5,2) NOT NULL,
    lift_status         varchar(20) NOT NULL,
    notes               varchar(255) NULL,
    primary key(lift_id),
    foreign key(driver_id) references students(student_id)
);

-- Test Data

INSERT INTO lifts(driver_id,origin,destination,departure_datetime,available_seats,cost_per_seat,lift_status,notes) VALUES(1,'Main Campus North Gate','City Centre Bus Station','2026-12-02 08:30:00',3,2.50,'Scheduled','Leaving promptly at 8:30 AM. Space for backpacks.');

INSERT INTO lifts(driver_id,origin,destination,departure_datetime,available_seats,cost_per_seat,lift_status,notes) VALUES(2,'Bishopstown Student Village','Main Campus Science Building','2026-12-02 09:00:00',2,2.00,'Scheduled','Can stop near Victoria Cross on the way.');

INSERT INTO lifts(driver_id,origin,destination,departure_datetime,available_seats,cost_per_seat,lift_status,notes) VALUES(5,'Main Campus Library','Kent Train Station','2026-12-04 17:15:00',0,3.00,'Full','Friday evening train connection.');

INSERT INTO lifts(driver_id,origin,destination,departure_datetime,available_seats,cost_per_seat,lift_status,notes) VALUES(1,'Douglas Village','Main Campus North Gate','2026-12-05 10:00:00',3,2.50,'Scheduled','Morning lab session commute.');
