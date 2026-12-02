Student Life System 

What is our Project about ?

The Student Lift System is web-based application to help students who need transport to and from college. It allows students to register and log in, offer lifts if they have a car, and request seats in lifts offered by other students. 

The aim of the system is to make travelling to college easier and help students connect with other students who are travelling to similar destinations. It can also help students share travel costs.

Main Features

1. Login: Students can log in using their account details.

2. Registration: New Students can create an account by entering their personal details.

3. Offer a Lift: Students who are drivers can create lift by entering the starting location, destination, departure date and time and available seats and cost per seat.

4. View Available Lifts: Students can view lift offers to find journeys that suit them.

5. Request a Lift: Passengers can request a seat on a avaliable lift.

6. Booking Status: Booking requests can have different statuses, such as Pending, Approved or Rejected.

7. Students Details: Student information is stored in the database, including contact details and whether the student is a driver.

Diagrams 



Activity Diagram 

This diagram shows the steps a student follows when registering, logining in, offering a lift and requesting a lift
<img width="500" alt="Activity Diagram on a Student System" src="https://github.com/user-attachments/assets/cb9ac59d-8e26-494e-a97f-69b30d7d5f71" />


Php Functionality 

PHP is used on the server side of the website to process information and communicate with the MySQL database. 

PHP is used for: 

Registration: Processing information entered by new students and saving their details in the database. 

Login: Checking the students login details and allowing access to the system. 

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























   


