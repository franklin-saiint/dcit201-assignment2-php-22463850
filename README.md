# DCIT 201 Assignment 2 (PHP)

- **Name:** Emmanuel Anane
- **Student ID:** 22463850
- **Repository:** https://github.com/franklin-saiint/dcit201-assignment2-php-22463850

Requires PHP 8.1 or later (enums and readonly properties). Tested with PHP 8.3.

## Question 1: Encapsulation

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
Record for Emmanuel Anane (22463850)
Average with no scores: 0.00
Add DCIT 201 = 82: true
Add DCIT 203 = 76.5: true
Add MATH 223 = 64: true
Add STAT 221 = 101: false
Add STAT 221 = -1: false
Add DCIT 201 again: false
Add dcit201: false
Score for DCIT 203: 76.5
Course count: 3
Average: 74.17
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for STAT 221: N/A
Empty name rejected: Name cannot be empty
Bad ID rejected: Student ID must be exactly 8 digits
Access blocked: Cannot access private property StudentRecord::$scores
Change blocked: Cannot modify readonly property StudentRecord::$studentId
```

### Testing

`private` controls **who can access** a property: only code inside the class. The class can still change it. `readonly` controls **how often it can be written**: once, after which it cannot change, even from inside the class.

`$studentId` is `public readonly` because other code may safely read it, and it must never change. `$scores` is `private` because it must change as courses are added, but only through `addScore()`, which checks each score.

## Question 2: Inheritance

Run:

```
cd q2-inheritance
php index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-30
Fresh Milk 1L (FD-002) - GHS 18.50 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 150.00 | Warranty: 6 months
Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 12 months | Storage: 128 GB
FD-001 on 2026-12-27: not expired
FD-002 on 2026-12-27: expired
After 10% off: Galaxy A15 (PH-001) - GHS 1620.00 | Warranty: 12 months | Storage: 128 GB
New price: GHS 1,620.00
Rejected: Discount must be from 0 to 100
SmartPhone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Testing

`SmartPhone` can use `$this->name` because it is `protected`, so subclasses can access it. `$sku` is `private`, so only code written in `Product` can access it. `SmartPhone` reads it through `getSku()`.

Error after adding `getSku()` to `FoodItem`:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 29
```

`getSku()` is declared `final` in `Product`, so no subclass may override it. PHP reports this when it loads the `FoodItem` class.

An item counts as expired from the day after its expiry date.

## Question 3: Polymorphism

Run:

```
cd q3-polymorphism
php index.php
```

Output:

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0244123567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0
```

### Testing

`checkout()` accepts any `PaymentMethod` and calls `getName()` and `getFee()`. PHP runs the version belonging to the object's actual class at run time, so the same lines give a different name and fee for each object.

To support a gift voucher, I would add a class such as `GiftVoucher implements PaymentMethod` with its own `getName()` and `getFee()`, load its file, and create the object where it is needed. I would not change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

Run:

```
cd q4-abstraction
php index.php
```

Output:

```
PS C:\Users\DELL\Desktop\New folder (2)\dcit201-assignment2-php-22463850\dcit201-assignment2-php-22463850\q4-abstraction> & "C:\xampp\php\php.exe" index.php
Student ID,Name,Score
22000001,Evelyn Anane,88
22000002,Emmanuel Anane,74
22000003,Akosua Yeboah,67
Records: 3. Generated on 2026-12-27
Saved to output/lab-scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22000001 | Evelyn Anane | 88 |
| 22000002 | Emmanuel Anane | 74 |
| 22000003 | Akosua Yeboah | 67 |

Records: 3. Generated on 2026-12-27
Saved to output/lab-scores.md

Blocked: Cannot instantiate abstract class ReportExporter
```

### Testing

`export()` is `final` so that every exporter follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are `abstract` because each format writes these differently, so every subclass must supply them.

- The **interface** `Exportable` says what an exporter can do. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds the shared data and steps, and leaves the formatting to subclasses.
- The **trait** `Timestampable` is reusable code that any class can include, without being related by inheritance.

## AI use statement

I used Claude (an AI tool made by Anthropic). From the assignment sheet, the AI was used to provide Ideas for the README not to generate any code
