# DCIT 201 Assignment 2: PHP
Name: Djangmatey Raphael Kofi
Student ID: 22446517
Repository: https://github.com/classic-rd/dcit201-assignment2-php-22446517.git


## Question 1: Encapsulation
Run:

    cd q1-encapsulation
    php index.php

Output:

```
Name: Ama Mensah
ID: 12345678
Average with no scores: 0
Add DCIT 201, 85: true
Add MATH 223, 72: true
Add STAT 111, 64.5: true
Score above 100: false
Duplicate course: false
Bad course code: false
DCIT 201 score: 85
Courses: 3
Average: 73.83
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for STAT 111: C
Grade for UGRC 110: N/A
Error: Name cannot be empty.
Error: Student ID must be exactly 8 digits.
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
```

### Answer
A private property can only be used inside its own class. A readonly property can be set once and never changed again.

$studentId is public so other code can read it, and readonly so nobody can change it. $scores is private so scores can only be added through addScore(), which checks them first.

## Question 2: Inheritance
Run:

    cd q2-inheritance
    php index.php

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-01-15
Electric Kettle (EL-001) - GHS 180.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 2,000.00, warranty 24 months, storage 128GB
Rice expired: false
Milk expired: true
After 10% discount: Galaxy A15 (PH-001) - GHS 1,800.00, warranty 24 months, storage 128GB
New price: 1800, SKU: PH-001
Error: Discount must be from 0 to 100.
SmartPhone is a Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answer
$name is protected, so child classes such as SmartPhone can use it. $sku is private, so only Product itself can use it. Child classes read it with getSku().

When I added getSku() to FoodItem, PHP showed:

    PHP Fatal error:  Cannot override final method Product::getSku() in .../Products.php on line 45

This happens because getSku() is declared final in Product, so a child class is not allowed to replace it.

## Question 3: Polymorphism
Run:

    cd q3-polymorphism
    php index.php

Output:

```
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Error: Phone number must be 10 digits starting with 0.
```

### Answer
checkout() accepts any object that implements PaymentMethod. It calls getName() and getFee(), and PHP runs the version that belongs to that object's class, so the result differs although checkout() never changes.

To add a gift voucher, I would write a new class, for example GiftVoucher, that implements PaymentMethod with getName() and getFee(). I would not change checkout(), the interface or the other payment classes.

## Question 4: Abstraction
Run:

    cd q4-abstraction
    php index.php

Output:

```
id,name,score
12345678,Ama Mensah,85
23456789,Kofi Boateng,72
34567890,Esi Owusu,91
Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# Lab Scores

| id | name | score |
| --- | --- | --- |
| 12345678 | Ama Mensah | 85 |
| 23456789 | Kofi Boateng | 72 |
| 34567890 | Esi Owusu | 91 |

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
```

### Answer
export() is final because the steps (header, rows, footer) must be the same for every exporter. formatHeader() and formatRow() are abstract because each format writes them differently, so each child class must supply its own.

The interface (Exportable) says what an exporter can do. The abstract class (ReportExporter) holds the shared code and the order of the steps. The trait (Timestampable) is a small reusable method, stamp(), that any class can use.

## Use of AI
I used Claude to explain the principles of object oriented programming, generate bunker names due to its ability to produce numerous names and finally, to help me write as well as test the code. I did not have an idea how the README should look like so it gave me a template as inspiration and I was able to draft this README. (Please I did same for Assignment 1)