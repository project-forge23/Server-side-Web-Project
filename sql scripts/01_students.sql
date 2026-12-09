CREATE DATABASE IF NOT EXISTS student_carpool;
USE student_carpool;

-- Student Lift System


CREATE TABLE students
(
    student_id          INT AUTO_INCREMENT,
    university_number   varchar(20) NOT NULL UNIQUE,
    first_name          varchar(50) NOT NULL,
    last_name           varchar(50) NOT NULL,
    email               varchar(100) NOT NULL UNIQUE,
    phone_number        varchar(20) NOT NULL,
    is_driver           BOOLEAN NOT NULL DEFAULT FALSE,
    car_model           varchar(80) NULL,
    license_plate       varchar(20) NULL,
    password_hash VARCHAR(255) NULL,
    primary key(student_id)
);

-- Test Data

INSERT INTO students(university_number,first_name,last_name,email,phone_number,is_driver,car_model,license_plate) VALUES('STU1001','Aoife','Murphy','aoife.murphy@campus.edu','085-111-2233',TRUE,'Toyota Yaris','211-C-4821');

INSERT INTO students(university_number,first_name,last_name,email,phone_number,is_driver,car_model,license_plate) VALUES('STU1002','Liam','O''Connor','liam.oconnor@campus.edu','086-222-3344',TRUE,'Volkswagen Golf','192-D-9012');

INSERT INTO students(university_number,first_name,last_name,email,phone_number,is_driver,car_model,license_plate) VALUES('STU1003','Ciara','Byrne','ciara.byrne@campus.edu','087-333-4455',FALSE,NULL,NULL);

INSERT INTO students(university_number,first_name,last_name,email,phone_number,is_driver,car_model,license_plate) VALUES('STU1004','Noah','Walsh','noah.walsh@campus.edu','083-444-5566',FALSE,NULL,NULL);

INSERT INTO students(university_number,first_name,last_name,email,phone_number,is_driver,car_model,license_plate) VALUES('STU1005','Mei','Lin','mei.lin@campus.edu','089-555-6677',TRUE,'Hyundai i20','221-L-3109');

INSERT INTO students(university_number,first_name,last_name,email,phone_number,is_driver,car_model,license_plate) VALUES('STU1006','Darragh','Kelly','darragh.kelly@campus.edu','085-666-7788',FALSE,NULL,NULL);
