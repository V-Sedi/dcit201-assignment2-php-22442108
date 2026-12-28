# DCIT 201 Assignment 2 — Object-Oriented Programming Principles in PHP

- **Full Name:** Boakye Vanessa Sedinam
- **Student ID:** 22442108
- **GitHub Repository:** https://github.com/V-Sedi/dcit201-assignment2-php-22442108.git

---

## How to Run Each Question

Make sure you have **PHP 8.1 or newer** installed (required for `readonly` properties and backed `enum`s).

```bash
# Question 1: Encapsulation
cd q1-encapsulation
php index.php
On Windows with XAMPP, if php is not on PATH, use C:\xampp\php\php.exe index.php

# Question 2: Inheritance
cd ../q2-inheritance
php index.php
On Windows with XAMPP, if php is not on PATH, use C:\xampp\php\php.exe index.php

# Question 3: Polymorphism
cd ../q3-polymorphism
php index.php
On Windows with XAMPP, if php is not on PATH, use C:\xampp\php\php.exe index.php

# Question 4: Abstraction
cd ../q4-abstraction
php index.php
On Windows with XAMPP, if php is not on PATH, use C:\xampp\php\php.exe index.php
```

---

## Program Outputs 

### Q1 — Encapsulation (`q1-encapsulation/index.php`)
```text
=== Q1: Student Academic Record ===
Student: Boakye Vanessa Sedinam (ID: 22442108)
Add DCIT 201 (84.5): true
Add MATH 223 (76.0): true
Add STAT 221 (68.0): true
Add score > 100 (ECON 211, 105): false
Add duplicate (DCIT 201, 90): false
Add bad code (dcit201, 70): false
Courses added: 3
Average score: 76.17
Grade DCIT 201: A
Grade MATH 223: B+
Grade STAT 221: C+
Grade PHYS 201 (not added): N/A
Caught empty name error: Name cannot be empty.
Caught private $scores access error: Cannot access private property StudentRecord::$scores
Caught readonly $studentId error: Cannot modify readonly property StudentRecord::$studentId
```

### Q2 — Inheritance (`q2-inheritance/index.php`)
```text
=== Q2: Campus Shop Products ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-11-30
Ideal Milk Pack (FD-002) - GHS 65.00 | Expires: 2027-06-15
HP ProBook 450 (EL-101) - GHS 8500.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-201) - GHS 4200.00 | Warranty: 24 months | Storage: 128 GB

Expiry check (today = 2026-12-28):
Jasmine Rice expired? Yes
Ideal Milk expired? No

After 10% discount on SmartPhone:
Samsung Galaxy A55 (SP-201) - GHS 3780.00 | Warranty: 24 months | Storage: 128 GB

Inheritance checks:
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Q3 — Polymorphism (`q3-polymorphism/index.php`)
```text
=== Q3: Checkout Payment Methods ===
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 9876 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50
Caught invalid MoMo number: Mobile money number must be 10 digits starting with 0.
```

### Q4 — Abstraction (`q4-abstraction/index.php`)
```text
=== Q4: CSV Export ===
StudentID,Name,Score
22442108,Boakye Vanessa Sedinam,88
22441002,Kwame Mensah,76
22441015,Akosua Owusu,91
Total records: 3 | Generated on 2026-12-28

=== Q4: Markdown Export ===
# DCIT 201 Lab Scores

| StudentID | Name | Score |
| --- | --- | --- |
| 22442108 | Boakye Vanessa Sedinam | 88 |
| 22441002 | Kwame Mensah | 76 |
| 22441015 | Akosua Owusu | 91 |

Total records: 3 | Generated on 2026-12-28

Saved files:
- .../q4-abstraction/output/lab_scores.csv
- .../q4-abstraction/output/lab_scores.md
Caught abstract instantiation error: Cannot instantiate abstract class ReportExporter
```

---

## Answers to "In Your README" Questions

### Q1 — Encapsulation
**Difference between `private` and `readonly`, and why `$studentId` is `public readonly` while `$scores` is `private`:**

- **`private`** restricts *visibility*: only code inside `StudentRecord` can read or write the property.
- **`readonly`** restricts *mutability*: once initialized (in the constructor), the property can never be reassigned—even from inside the class.
- **`$studentId` is `public readonly`** because other code needs to read the student's ID freely, and an ID never changes after the record is created.
- **`$scores` is `private`** because the array must remain mutable *through `addScore()`* so new courses can be added, while blocking outside code from inserting invalid scores, bad course codes, or duplicate keys directly.

### Q2 — Inheritance
**Why `SmartPhone` can use `$this->name` but not `$this->sku`:**

`$name` is declared `protected` in `Product`, so it is visible to `Product` and all of its subclasses (`ElectronicItem`, `SmartPhone`, etc.). `$sku` is declared `private` in `Product`, so it is only visible inside `Product` itself—subclasses must use the inherited `getSku()` method to read it.

**Error when trying to override `getSku()` in `FoodItem`:**

```text
Fatal error: Cannot override final method Product::getSku() in .../q2-inheritance/FoodItem.php on line XX
```

**![(**1798496692329_image.png)
![alt text](1798496713780_image.png)

**Explanation:** `getSku()` is marked `final` in `Product`, which stops any subclass from changing how the SKU is returned.

### Q3 — Polymorphism
**How `checkout()` gives a different result for each object without changing its code:**

`checkout()` accepts the interface type `PaymentMethod`, not a concrete class. When it calls `$method->getName()` and `$method->getFee($amount)`, PHP uses **dynamic dispatch** at run time to invoke the implementation belonging to the actual object passed in (`MobileMoney`, `CardPayment`, `CashPayment`, or `BankTransfer`).

**Adding a new payment type (e.g., a gift voucher):**

- **Add:** a new class (e.g., `GiftVoucher implements PaymentMethod`) implementing `getName()` and `getFee(float $amount)`.
- **Do not change:** `PaymentMethod`, `checkout()`, or any of the existing payment classes.


### Q4 — Abstraction
**Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`:**

This follows the **Template Method** pattern. Every report exporter must follow the exact same sequence (header → each row → footer), so `export()` is `final` to lock down that workflow. However, each format renders headers and rows differently, so `formatHeader()` and `formatRow()` are `abstract`, forcing each subclass to supply its own formatting rules.

**Comparing the roles of the interface, abstract class, and trait:**

- **Interface (`Exportable`):** Defines the public contract (`export()` and `getFileExtension()`) that callers like `saveReport()` depend on, regardless of inheritance hierarchy.
- **Abstract class (`ReportExporter`):** Shares state (`$title`, `$date`), common behavior (`export()`, `formatFooter()`), and enforces subclass hooks (`formatHeader()`, `formatRow()`).
- **Trait (`Timestampable`):** Provides reusable horizontal helper logic (`stamp(string $date)`) that can be mixed into classes without forcing them into the same inheritance tree.

---

## AI Usage Statement

I used Gemini as a study and coding assistant while working on this assignment to generate initial PHP code examples and explanations for the four OOP principles. I reviewed the code, verified it locally with `php`, and made sure I can explain every line during the lab demo.
