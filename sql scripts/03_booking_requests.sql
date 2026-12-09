USE student_carpool;


-- Student Lift System

CREATE TABLE booking_requests
(
    booking_id       INT AUTO_INCREMENT,
    lift_id          INT NOT NULL,
    passenger_id     INT NOT NULL,
    seats_requested  INT NOT NULL DEFAULT 1,
    pickup_note      varchar(200) NULL,
    request_status   varchar(20) NOT NULL,
    primary key(booking_id),
    foreign key(lift_id) references lifts(lift_id),
    foreign key(passenger_id) references students(student_id)
);

-- Test Data

INSERT INTO booking_requests(lift_id,passenger_id,seats_requested,pickup_note,request_status) VALUES(1,3,1,'Waiting beside the security cabin at North Gate.','Approved');

INSERT INTO booking_requests(lift_id,passenger_id,seats_requested,pickup_note,request_status) VALUES(1,4,1,'Can meet at the main roundabout if easier.','Pending');

INSERT INTO booking_requests(lift_id,passenger_id,seats_requested,pickup_note,request_status) VALUES(2,6,1,'Outside Block B reception.','Approved');

INSERT INTO booking_requests(lift_id,passenger_id,seats_requested,pickup_note,request_status) VALUES(3,3,1,'Have one small weekend duffel bag.','Rejected');

INSERT INTO booking_requests(lift_id,passenger_id,seats_requested,pickup_note,request_status) VALUES(3,4,1,'Looking for a last-minute seat to the station.','Rejected');
