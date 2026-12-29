# DCIT 201 Assignment 2

**Name:** Etornam Wugah  
**Student ID:** 22458421

**GitHub Repository:** https://github.com/etornamwugah8-cloud/dcit201-assignment2-php-22458421

## About the Project

This project contains my work on the four questions for DCIT 201 Assignment 2. The questions cover the four main OOP principles: encapsulation, inheritance, polymorphism and abstraction.

Each question is in its own folder, with an `index.php` file used to test the program.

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

## How to Run the Programs

I used PHP 8.5.14 to run the programs.

Open PowerShell in the main project folder and run:

```powershell
C:\php\php.exe q1-encapsulation/index.php
C:\php\php.exe q2-inheritance/index.php
C:\php\php.exe q3-polymorphism/index.php
C:\php\php.exe q4-abstraction/index.php
```

## Program Outputs

### Question 1: Encapsulation

The program creates a student record, adds course scores and checks invalid entries. It also calculates the average, assigns grades and tests the protection of private and readonly properties.

```text
STUDENT ACADEMIC RECORD
-----------------------
Student ID: 12345678
Student Name: Etornam Wugah

ADDING COURSE SCORES
bool(true)
bool(true)
bool(true)
bool(true)

TESTING INVALID ENTRIES
bool(false)
bool(false)
bool(false)
bool(false)

ACADEMIC SUMMARY
Number of Courses: 4
Average Score: 71

COURSE GRADES
DCIT 201: A
MATH 223: B+
STAT 211: C+
DCIT 205: D+
DCIT 299: N/A

TESTING ENCAPSULATION
Empty name rejected: Name cannot be empty.
Private scores protected: Cannot access private property StudentRecord::$scores
Readonly ID protected: Cannot modify readonly property StudentRecord::$studentId
```

**In your README: Explain the difference between private and readonly, and why studentId is public and readonly while scores is private.**

The `private` keyword controls access to a property. It means the property can only be accessed directly inside the class where it was declared.

The `readonly` keyword prevents a property from being changed after it has been initialized.

I made `studentId` public and readonly because it needs to be accessible outside the class, but it should not be changed after the student record is created. The scores are private because they should only be accessed and modified through the methods provided by the class.

### Question 2: Inheritance

I created a parent `Product` class and used it to create `FoodItem` and `ElectronicItem` classes. The `SmartPhone` class extends `ElectronicItem`.

```text
CAMPUS SHOP PRODUCT SYSTEM
--------------------------
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2026-12-20
Milk Powder (FD-002) - GHS 85.00 | Expiry: 2027-06-30
Rice expired: Yes
Milk expired: No
HP Laptop (EL-001) - GHS 4500.00 | Warranty: 24 months
Samsung Galaxy (EL-002) - GHS 3200.00 | Warranty: 12 months | Storage: 256GB

AFTER 10% PHONE DISCOUNT
Samsung Galaxy (EL-002) - GHS 2880.00 | Warranty: 12 months | Storage: 256GB

INHERITANCE CHECKS
SmartPhone is ElectronicItem: Yes
SmartPhone is Product: Yes
SmartPhone parent class: ElectronicItem

PRIVATE PROPERTY CHECK
SKU is private: Yes
```

**In your README: Explain why SmartPhone can use `$this->name` but not `$this->sku`. Then try to override getSku() in FoodItem, paste the error and explain it.**

The `name` property is protected, so it can be accessed by the child classes that inherit from `Product`. The `sku` property is private, so it can only be accessed directly inside the `Product` class. A child class can still access the SKU through the public `getSku()` method.

When I tried to override `getSku()` in `FoodItem`, PHP produced this error:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

This happens because `getSku()` was declared as a `final` method in the parent class. A final method cannot be overridden by a child class.

### Question 3: Polymorphism

The four payment classes implement the same `PaymentMethod` interface. Each payment method calculates its own fee, but they can all be handled by the same `checkout()` function.

```text
CAMPUS SHOP PAYMENT CHECKOUT
----------------------------
MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ending in 3456 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL FEES: GHS 10.50

INVALID MOBILE MONEY TEST
Rejected: Phone number must contain 10 digits and start with 0.
```

**In your README: Explain how checkout() gives a different result for each object although its code never changes. Say what you would need to add, and what you would not need to change, to support a new payment type such as a gift voucher.**

The `checkout()` function accepts objects that implement the `PaymentMethod` interface. Each payment class has its own implementation of `getName()` and `getFee()`. This is why the same function can produce different results depending on the payment object passed to it.

To add a gift voucher, I would create a new `GiftVoucher` class that implements the `PaymentMethod` interface and provides the required methods. I would not need to change the existing `checkout()` function.

### Question 4: Abstraction

I used an interface, a trait and an abstract class to build the report exporting system. The CSV and Markdown exporters follow the same general process but format the reports differently.

```text
REPORT EXPORT SYSTEM
--------------------

CSV REPORT:
"Student Scores Report"
Student,Course,Score
"Etornam Wugah","DCIT 201","85"
"Ama Mensah","MATH 223","76"
"Kojo Asante","STAT 211","68"

Records: 3
Generated on 2026-12-29
MARKDOWN REPORT:
# Student Scores Report

| Student | Course | Score |
| --- | --- | --- |
| Etornam Wugah | DCIT 201 | 85 |
| Ama Mensah | MATH 223 | 76 |
| Kojo Asante | STAT 211 | 68 |

Records: 3
Generated on 2026-12-29
SAVING REPORTS:
C:\Users\DELL\Desktop\dcit201-assignment2-php-22458421\q4-abstraction/output/student-scores.csv
C:\Users\DELL\Desktop\dcit201-assignment2-php-22458421\q4-abstraction/output/student-scores.md

ABSTRACT CLASS TEST:
Cannot instantiate abstract class: Cannot instantiate abstract class ReportExporter
```

**In your README: Explain why export() is final while formatHeader() and formatRow() are abstract. Compare the roles of the interface, the abstract class and the trait in your solution.**

The `export()` method is final because the main exporting process should remain the same for all exporters. The `formatHeader()` and `formatRow()` methods are abstract because each exporter needs to provide its own way of formatting the report.

The interface defines the methods that a class must implement. The abstract class contains the common exporting process and the methods that child classes must complete. The trait provides the timestamp method, which can be reused in the class.

## AI Usage

I used AI to explain some PHP concepts and help me understand and troubleshoot errors encountered while working on the assignment.


