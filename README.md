Student Life System 

What is our Project about ?

The Student Lift System is web-based application to help students who need transport to and from college. It allows students to register and log in, offer lifts if they have a car, and request seats in lifts offered by other students. 

The aim of the system is to make travelling to college easier and help students connect with other students who are travelling to similar destinations. It can also help students share travel costs.

Main Features

 Offer a Lift: Students who are drivers can create lift by entering the starting location, destination, departure date and time and available seats and cost per seat.

 View Available Lifts: Students can view lift offers to find journeys that suit them.

 Request a Lift: Passengers can request a seat on a avaliable lift.

 Booking Status: Booking requests can have different statuses, such as Pending, Approved or Rejected.

 Students Details: Student information is stored in the database, including contact details and whether the student is a driver.

Diagrams 



Activity Diagram 

This diagram shows the steps a student follows when registering, logining in, offering a lift and requesting a lift
<img width="366" height="581" alt="Activity Diagram on a Student System" src="https://github.com/user-attachments/assets/180a552f-b848-480f-ba7b-39e6e01b611c" />



Php Functionality 

PHP is used on the server side of the website to process information and communicate with the MySQL database. 

PHP is used for: 

Database connection: Connectng to the website to the MySQL database. 

Lift management: Processing lift details submitted by drivers and saving them in the database.

Booking Requests: Saving passenger requests and updating their booking status. 

Database Design 

The Student Lift System uses HeidiSQL database containing the three main tables 

Table 1: Students 

This table stores student information. 

Fields include:

1. student_id (Primary Key)
2. university_number
3. first_name
4. last_name
5. email
6. phone_number
7. is_driver
8. car_model
9. license_plate

Table 2: Lifts 

This table stores lift offers created by Student drivers

Fields include: 

1. lift.id (Primary Key)
2. driver_id (Foreign Key)
3. orign
4. destination
5. departure_datetime
6. available_seats
7. cost_per_seat
8. lift_status
9. notes

Table 3: booking_requests

This table stores requests made by passengers who want to book a seat on a lift. 

Fields include: 

1. booking_id(Primary Key)
2. lift_id ( Foreign Key)
3. passenger_id ( Foreign Key)
4. seats_requested
5. pickup_note
6. request_status

The Entity Relationship Diagram (ERD)

The database has three connected tables: 
1. One student can offer multiple lifts
2. One lift can receive multiple booking requests
3. One student can make multilple booking requests

Entity Relationship Diagram 

<img width="500" alt="Student Lift System drawio" src="https://github.com/user-attachments/assets/83a93885-67be-4c9e-9352-669edd70e898" />


References 

SQL - INSERT INTO Statement - https://youtu.be/Dndsh1dcx-U?si=MUayknQuEGaVHJlc

How to Create Database & Table in HeidiSQL | 2 Methods | SQL Tutorial – https://youtu.be/T3D-h3ufDh8?si=a2e3UO-umv6e2a7C

Activity Diagram link on lucidchart- https://lucid.app/lucidchart/03d79cee-de48-4ac6-8aae-9e3daf3035ab/edit?viewport_loc=-2036%2C463%2C5657%2C2548%2C0_0&invitationId=inv_fcaad7d4-f83f-49b9-ba87-d0e0ac693e28

Entity Relationship Diagram (ERD) link - https://drive.google.com/file/d/1aNTJW732n_Nk3rCbEceu77N2XeXKOpo2/view?usp=sharing






















   



## Running the project locally

1. Check out the **main** branch. Start MySQL and Apache in XAMPP.
2. On a fresh MySQL server, import the three files in **sql scripts** in numbered order. They create and populate **student_carpool**. For an existing installation, back it up and add the missing **password_hash** column with **ALTER TABLE students ADD COLUMN password_hash VARCHAR(255) NULL** if the column is absent. Use the existing database to run that statement.
3. Put the repository folder in **htdocs** and open **http://localhost/Server-side-Web-Project/StudentLift/index.php**. Match the database details in **db_connect.php** to your local setup.
4. Register two test accounts with different university numbers and emails. Select the driver option and provide a registration plate for one account. The SQL sample accounts have no passwords.
5. Sign in as the driver, offer a lift, and sign out. Sign in as the passenger, filter for the lift, request a seat, and open My Bookings. Sign in as the driver, open Manage Requests, and approve or reject it.
