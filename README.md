# DCIT 201 Assignment 2

**Name:** Etornam Wugah  
**Student ID:** 22458421

**GitHub Repository:** https://github.com/etornamwugah8-cloud/dcit201-assignment2-php-22458421

## About the Project

This project contains my solutions to the four questions in the DCIT 201 PHP OOP assignment. Each question focuses on one of the main concepts we have studied:

- Question 1: Encapsulation
- Question 2: Inheritance
- Question 3: Polymorphism
- Question 4: Abstraction

Each question has its own folder and a separate `index.php` file for testing.

## Folder Structure

```text
dcit201-assignment2-php-22458421/
├── q1-encapsulation/
├── q2-inheritance/
├── q3-polymorphism/
├── q4-abstraction/
│   └── output/
│       ├── student-scores.csv
│       └── student-scores.md
└── README.md
```

## Running the Programs

I used PHP 8.5.14 to run and test the programs.

To run them, open PowerShell in the main project folder and use these commands:

```powershell
C:\php\php.exe q1-encapsulation/index.php
C:\php\php.exe q2-inheritance/index.php
C:\php\php.exe q3-polymorphism/index.php
C:\php\php.exe q4-abstraction/index.php
```

## Program Outputs

### Question 1: Encapsulation

This program creates a student record and stores the student's course scores. I also tested what happens when invalid scores or course codes are entered, when a course is added twice, and when someone tries to access private data.

```text
Student: Etornam Wugah
Student ID: 12345678

Course Scores:
DCIT 201: 85
MATH 223: 76
STAT 211: 68
DCIT 205: 55

Average Score: 71

Grades:
DCIT 201: A
MATH 223: B+
STAT 211: C+
DCIT 205: D+

Invalid score rejected.
Duplicate course rejected.
Invalid course code rejected.
Negative score rejected.
Empty name rejected.
Private scores cannot be accessed directly.
Readonly student ID cannot be modified.
```

### Question 2: Inheritance

For this question, I used a parent `Product` class and created child classes for food items and electronic items. `SmartPhone` also inherits from `ElectronicItem`.

```text
Food Items:
Rice: Expired
Milk: Not expired

Electronic Items:
HP Laptop
Price: 4500
Warranty: 24 months

Samsung Galaxy
Price: 3200
Warranty: 12 months
Storage: 256GB

After 10% discount:
Samsung Galaxy: 2880

SmartPhone is an ElectronicItem: Yes
SmartPhone is a Product: Yes
Parent class of SmartPhone: ElectronicItem

SKU is private: Yes
```

### Question 3: Polymorphism

This question uses different payment classes. They all implement the same `PaymentMethod` interface, but each one calculates its payment fee differently.

```text
Payment Method: MTN Mobile Money
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card Payment
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: Bank Transfer
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

Total Fees: GHS 10.50

Invalid mobile money number rejected.
```

### Question 4: Abstraction

I used an abstract `ReportExporter` class to handle the general report exporting process. The CSV and Markdown classes provide their own formatting. The program creates both reports and saves them in the `output` folder.

```text
CSV Report Generated
Markdown Report Generated

Both reports saved successfully.

ReportExporter is abstract and cannot be instantiated directly.
```

## Questions and Answers

### Question 1: Encapsulation

**Why is studentId public readonly while scores are private?**

The student ID needs to be accessible, but it should not be changed after the student record is created. The scores are private so they cannot be changed directly from outside the class.

**How does encapsulation protect the student record?**

It controls how the data is accessed and changed. For example, the `addScore()` method checks that a score is valid before adding it.

### Question 2: Inheritance

**Why is name protected while SKU is private?**

The name is protected so child classes can use it. The SKU is private, so it can only be accessed inside the Product class through its getter method.

**What happens if a child class tries to override a final method?**

PHP will produce a fatal error because a final method cannot be overridden.

### Question 3: Polymorphism

**How does the checkout function demonstrate polymorphism?**

The checkout function accepts different payment objects through the same interface. Each payment class has its own way of calculating the fee, but they can all be used with the same function.

**How can another payment method be added without changing checkout?**

I can create another class that implements the `PaymentMethod` interface and defines the required methods. The checkout function does not need to be changed.

### Question 4: Abstraction

**Why is the export method final while formatHeader and formatRow are abstract?**

The export method handles the main exporting process, so I made it final to prevent child classes from changing it. The formatting methods are abstract because each exporter needs to implement them differently.

**What is the difference between an interface, an abstract class, and a trait?**

An interface specifies methods a class must implement. An abstract class can have both normal methods and methods that child classes must implement. A trait allows methods to be reused in different classes.

## AI Usage

I used AI tools to help me understand some PHP OOP concepts and troubleshoot errors while working on the questions. I also used them to get explanations of some parts of the code. I ran and tested the programs during development.

