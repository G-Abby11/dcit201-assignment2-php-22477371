# DCIT 201 – Assignment 2 (PHP)

## Student Information
- **Name:** Gausu Abiba
- **Student ID:** 22477371
- **Course:** DCIT 201 – Programming I
- **Assignment:** Assignment 2 – Object-Oriented Programming in PHP

## Project Description

This project contains four PHP programs demonstrating the main object-oriented programming concepts:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is stored in its own folder and includes an `index.php` file for testing.

## Requirements

- PHP 8 or later
- Visual Studio Code or another code editor
- Command Prompt or PowerShell

## How to Run the Programs

Open the project folder in VS Code.

Open the terminal and run each question separately:

**Question 1 – Encapsulation**
```powershell
cd q1-encapsulation
php index.php
```

**Question 2 – Inheritance**
```powershell
cd ..\q2-inheritance
php index.php
```

**Question 3 – Polymorphism**
```powershell
cd ..\q3-polymorphism
php index.php
```

**Question 4 – Abstraction**
```powershell
cd ..\q4-abstraction
php index.php
```

---

# QUESTION 1 – ENCAPSULATION

## Description

This program demonstrates encapsulation using a `StudentRecord` class.

It stores a student's ID, name, and course scores. It also validates student information, prevents duplicate course entries, calculates the average score, and determines grades.

The student's ID is declared `public readonly`, while the name and scores are protected through private properties and public methods.

## Test Results

The program successfully demonstrates:

- Adding valid course scores.
- Rejecting scores above 100.
- Rejecting duplicate course codes.
- Rejecting invalid course codes.
- Calculating the average score.
- Assigning grades.
- Rejecting invalid student IDs.
- Rejecting empty student names.
- Protecting private scores and the readonly student ID.

### Sample Output

```text
===== STUDENT ACADEMIC RECORD TEST =====

Student ID: 22477371
Student Name: Gausu Abiba

Adding DCIT 201: bool(true)
Adding STAT 112: bool(true)
Adding MATH 126: bool(true)

Adding score above 100: bool(false)
Adding duplicate course: bool(false)
Adding invalid course code: bool(false)

===== ACADEMIC RESULTS =====
DCIT 201 Score: 85
DCIT 201 Grade: A
STAT 112 Grade: B+
MATH 126 Grade: C+
Missing Course Grade: N/A
Total Courses: 3
Average Score: 75

===== ERROR TESTS =====
Invalid student ID rejected: Student ID must contain exactly 8 digits.
Empty name rejected: Name cannot be empty.
Private scores protected.
Readonly student ID protected.
Average with no scores: 0

===== TESTING COMPLETE =====
```

## Explanation

### 1. What is the difference between private and readonly?

`private` prevents a property from being accessed directly outside its class. It can still be changed by methods within the class.

`readonly` allows a property to be initialized once, but it cannot be changed after initialization.

### 2. Why is studentId public readonly while scores are private?

The student ID is public readonly because it should be accessible but should not be changed after the object is created.

The scores are private because they should only be accessed or modified through controlled methods. This protects the student's academic records from unauthorized changes.

---

# QUESTION 2 – INHERITANCE

## Description

This program demonstrates inheritance using a campus shop product management system.

The parent class is `Product`. The child classes are:

- `FoodItem`
- `ElectronicItem`
- `SmartPhone`

The child classes inherit common properties and methods from the parent class while adding their own information.

## Test Results

The program demonstrates:

- Creating food and electronic products.
- Creating a smartphone through inheritance.
- Displaying product summaries.
- Checking whether food items have expired.
- Applying discounts.
- Confirming the inheritance relationships.

### Sample Output

```text
===== CAMPUS SHOP PRODUCT TEST =====

===== PRODUCT SUMMARIES =====
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry Date: 2025-06-30
Milk Powder (FD-002) - GHS 85.00 - Expiry Date: 2027-12-31
Laptop (EL-001) - GHS 4500.00 - Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3200.00 - Warranty: 12 months - Storage: 256 GB

===== EXPIRY TESTS =====
Jasmine Rice expired: bool(true)
Milk Powder expired: bool(false)

===== DISCOUNT TEST =====
Phone before discount: Samsung Galaxy (SP-001) - GHS 3200.00 - Warranty: 12 months - Storage: 256 GB
Phone after 10% discount: Samsung Galaxy (SP-001) - GHS 2880.00 - Warranty: 12 months - Storage: 256 GB

===== INHERITANCE TEST =====
SmartPhone is a Product: bool(true)
SmartPhone direct parent class: ElectronicItem
ElectronicItem parent class: Product

===== TESTING COMPLETE =====
```

## Explanation

### 1. Why can SmartPhone access $this->name but not $this->sku?

The `name` property is declared `protected` in the `Product` class. This means it can be accessed inside the parent class and its child classes.

The `sku` property is declared `private`. This means it can only be accessed directly inside the `Product` class.

Therefore, `SmartPhone` can access `$this->name`, but it cannot directly access `$this->sku`.

### 2. What happens if getSku() is overridden in FoodItem?

The `getSku()` method is declared `final` in the `Product` class.

PHP does not allow a child class to override a final method. Attempting to override it produces a fatal error similar to:

```text
Cannot override final method Product::getSku()
```

This is why `FoodItem` uses the inherited `getSku()` method instead of defining another one.

### 3. Explanation of the getSummary() requirement

The assignment requires `getSummary()` in `Product` to be `final`, but it also requires child classes to add their own information to the summary.

In PHP, a final method cannot be overridden by a child class.

To handle this, I kept `getSummary()` final and introduced a protected method called `getAdditionalDetails()`.

The child classes provide their additional information through this method. The parent class then includes that information when generating the summary.

This allows the child classes to add their details while keeping the main `getSummary()` method final.

---

# QUESTION 3 – POLYMORPHISM

## Description

This program demonstrates polymorphism using a checkout and payment system.

The `PaymentMethod` interface defines two methods:

- `getName()`
- `getFee()`

Different payment classes implement this interface:

- `MobileMoney`
- `CardPayment`
- `CashPayment`
- `BankTransfer`

Each payment method calculates its fee differently.

## Test Results

The program demonstrates:

- Mobile Money payments.
- Card payments.
- Cash payments.
- Bank transfers.
- Different transaction fees.
- Total payment calculations.
- Rejection of an invalid mobile money number.

### Sample Output

```text
===== CHECKOUT PAYMENT TEST =====

Payment Method: Mobile Money (MTN) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Payment Method: Card ending in 5678 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Payment Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Payment Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

===== ERROR TEST =====
Invalid mobile money number rejected: Phone number must contain 10 digits starting with 0.

===== TESTING COMPLETE =====
```

## Explanation

### 1. How does polymorphism work in checkout()?

The `checkout()` function accepts any object that implements the `PaymentMethod` interface.

It calls `getName()` and `getFee()` without needing to know the exact payment class being used.

Each payment class provides its own implementation of these methods. This allows the same checkout function to work with different payment methods.

### 2. What would be needed to support gift vouchers?

A `GiftVoucher` class could be created to implement the `PaymentMethod` interface.

It would provide its own `getName()` and `getFee()` methods. The existing `checkout()` function would then be able to accept it without needing to be rewritten.

---

# QUESTION 4 – ABSTRACTION

## Description

This program demonstrates abstraction using a report exporting system.

It uses:

- An interface called `Exportable`.
- An abstract class called `ReportExporter`.
- A trait called `Timestampable`.
- Two concrete exporter classes: `CsvExporter` and `MarkdownExporter`.

The program generates reports in CSV and Markdown formats and saves them in an output folder.

## Test Results

The program demonstrates:

- Generating CSV reports.
- Generating Markdown reports.
- Adding timestamps.
- Counting report records.
- Saving generated reports to files.
- Preventing direct creation of an abstract class.

### Sample Output

```text
===== REPORT EXPORTER TEST =====

===== CSV REPORT =====
Student,"DCIT 201","STAT 112"
Ama,85,78
Kojo,72,88
Abena,91,80
Total records: 3
Generated on 2026-12-24

===== MARKDOWN REPORT =====
# Student Scores Report

| Student | DCIT 201 | STAT 112 |
| --- | --- | --- |
| Ama | 85 | 78 |
| Kojo | 72 | 88 |
| Abena | 91 | 80 |
Total records: 3
Generated on 2026-12-24

===== SAVE REPORTS =====
CSV saved to: q4-abstraction/output/student-scores.csv
Markdown saved to: q4-abstraction/output/student-scores.md

===== ABSTRACT CLASS TEST =====
Abstract class instantiation rejected: Cannot instantiate abstract class ReportExporter

===== TESTING COMPLETE =====
```

## Explanation

### 1. Why is export() final while formatHeader() and formatRow() are abstract?

The `export()` method is final because the main export process should remain the same for every report format.

The `formatHeader()` and `formatRow()` methods are abstract because different exporters need to format their headers and rows differently.

The child classes provide their own implementations of these abstract methods.

### 2. What is the difference between an interface, an abstract class, and a trait?

**Interface:** An interface defines methods that a class must implement. It describes what a class should do.

**Abstract class:** An abstract class can contain both completed methods and abstract methods. It provides a common structure for related classes.

**Trait:** A trait allows methods to be reused in different classes without requiring inheritance from a common parent class.

In this program, `Exportable` defines the required exporting methods, `ReportExporter` provides the common exporting structure, and `Timestampable` provides reusable timestamp functionality.

---

# AI TOOL USAGE

AI tools were used for guidance in understanding some PHP concepts and solving programming errors.The assignment was developed by me and the code was run and tested locally using PHP.
---

## Conclusion

This assignment demonstrates the four main object-oriented programming concepts in PHP: encapsulation, inheritance, polymorphism, and abstraction.

Each question includes a working program and tests to demonstrate its functionality.
## GitHub Repository
https://github.com/G-Abby11/dcit201-assignment2-php-22477371
