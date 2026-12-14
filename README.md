# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

- **Name:** Nkansah Stephen Darko
- **Student ID:** 22462308
- **Repository:** https://github.com/nkansahstephendarko-rgb/dcit201-assignment2-php-22462308

Each question is in its own folder and shows one of the four principles of object-oriented programming: encapsulation, inheritance, polymorphism and abstraction. Every PHP file starts with `declare(strict_types=1);` and has a comment with my name, student ID and question number.

## Requirements

PHP 8.1 or newer (the code uses enums, readonly properties and constructor property promotion). I tested it with PHP 8.3.6.

## How to run

Open a terminal, go into the question's folder and run `php index.php`.

```
cd q1-encapsulation && php index.php
cd ../q2-inheritance && php index.php
cd ../q3-polymorphism && php index.php
cd ../q4-abstraction && php index.php
```

Question 4 also creates `output/lab_scores.csv` and `output/lab_scores.md`. Those two files are committed in the repository.

---

## Question 1: Encapsulation (Student Academic Record)

Files: `StudentRecord.php` (the class) and `index.php` (the test program).

### Output

```
=== 1. Creating a record (name is trimmed) ===
Student ID : 22462308
Name       : [Nkansah Stephen Darko]

=== 2. Invalid student IDs are rejected ===
ID '1234' rejected: Student ID must be exactly 8 digits.
ID '2246230A' rejected: Student ID must be exactly 8 digits.
ID '224623089' rejected: Student ID must be exactly 8 digits.
ID '' rejected: Student ID must be exactly 8 digits.

=== 3. Valid scores are added ===
addScore('DCIT 201', 85.5) -> true
addScore('DCIT 205', 77) -> true
addScore('MATH 121', 68) -> true
addScore('STAT 111', 52) -> true
addScore('UGRC 110', 61.5) -> true
Courses stored: 5

=== 4. Bad scores are rejected (addScore returns false) ===
addScore('DCIT 301', 100.5) -> false   (score above 100)
addScore('DCIT 302', -1) -> false   (score below 0)
addScore('DCIT 201', 90) -> false   (duplicate course)
addScore('dcit 303', 70) -> false   (lowercase letters in code)
addScore('DCIT303', 70) -> false   (no space in code)
addScore('DCIT 3031', 70) -> false   (four digits in code)
Courses stored (unchanged): 5
DCIT 201 is still: 85.5 (the duplicate did not overwrite it)

=== 5. Average ===
Average: 68.80
Average of a record with no scores: 0

=== 6. Grades ===
DCIT 201: 85.5 -> A
DCIT 205: 77 -> B+
MATH 121: 68 -> C+
STAT 111: 52 -> D
UGRC 110: 61.5 -> C
PHYS 101 (never added): N/A

=== 7. Grade scale boundaries ===
100 -> A
 80 -> A
 79 -> B+
 75 -> B+
 74 -> B
 70 -> B
 69 -> C+
 65 -> C+
 64 -> C
 60 -> C
 59 -> D+
 55 -> D+
 54 -> D
 50 -> D
 49 -> E
 45 -> E
 44 -> F
  0 -> F

=== 8. Encapsulation: things that must fail ===
setName("   ") rejected: Name cannot be empty.
Reading $record->scores failed: Cannot access private property StudentRecord::$scores
Writing $record->scores failed: Cannot access private property StudentRecord::$scores
Changing $record->studentId failed: Cannot modify readonly property StudentRecord::$studentId
studentId is still: 22462308
```

### Private and readonly

`private` and `readonly` answer two different questions. `private` is about **who can see or use** a property: only code inside the same class. `readonly` is about **whether the value can change**: it can be set once, when the object is created, and never again. That applies to everyone, including the class's own methods. A property can be one, the other, or both.

`$studentId` is `public readonly` because other code has a good reason to read it (to show or look up a student) but nobody should ever change it. `readonly` gives that protection, and since reading is harmless, a getter is not needed. The output above shows that `$record->studentId = '99999999'` fails.

`$scores` is `private` because it holds the rules of the record: scores must be 0 to 100, course codes must look like `DCIT 201`, and a course can only be added once. If `$scores` were public, any code could write `$record->scores['X'] = 500` and skip those checks. Keeping it private forces everything through `addScore()`. It is also not `readonly`, because a readonly array cannot be changed after it is set, and `addScore()` needs to add to it.

---

## Question 2: Inheritance (Campus Shop Products)

Files: `Product.php`, `FoodItem.php`, `ElectronicItem.php`, `SmartPhone.php` and `index.php`.

Notes on my choices: `getSku()` and `getPrice()` are `final`. `getSummary()` is **not** final, because `FoodItem`, `ElectronicItem` and `SmartPhone` all have to extend it. I also made `applyDiscount()` `final`, so subclasses inherit it and cannot rewrite it.

### Output

```
=== 1. Summaries ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50 - Expires: 2026-11-30
USB-C Charger (EL-001) - GHS 85.00 - Warranty: 12 months
Galaxy A15 (SP-001) - GHS 2400.00 - Warranty: 24 months - Storage: 128GB

=== 2. isExpired() with today = 2026-12-14 ===
Jasmine Rice (expires 2027-06-30): false
Fresh Milk   (expires 2026-11-30): true
Milk on its expiry day (2026-11-30): false

=== 3. applyDiscount() on the phone ===
Before: Galaxy A15 (SP-001) - GHS 2400.00 - Warranty: 24 months - Storage: 128GB
After 15% off: Galaxy A15 (SP-001) - GHS 2040.00 - Warranty: 24 months - Storage: 128GB
Price now: 2040

=== 4. applyDiscount() is inherited, not rewritten ===
FoodItem::applyDiscount() is declared in Product
ElectronicItem::applyDiscount() is declared in Product
SmartPhone::applyDiscount() is declared in Product
Rice after 10% off: Jasmine Rice 5kg (FD-001) - GHS 108.00 - Expires: 2027-06-30

=== 5. A SmartPhone is a Product ===
$phone instanceof SmartPhone     : true
$phone instanceof ElectronicItem : true
$phone instanceof Product        : true
$phone instanceof FoodItem       : false
get_parent_class($phone)         : ElectronicItem
Inheritance chain                : SmartPhone -> ElectronicItem -> Product

=== 6. Cases that must fail ===
applyDiscount(150) rejected: Discount must be between 0 and 100 percent.
Expiry '2026-02-31' rejected: Expiry date must be a real date in Y-m-d format.
Expiry '30/06/2027' rejected: Expiry date must be a real date in Y-m-d format.
```

### Why SmartPhone can use `$this->name` but not `$this->sku`

`$name` is `protected`, which means the class and every class that extends it can use it. `SmartPhone` extends `ElectronicItem`, which extends `Product`, so `$this->name` works. `$sku` is `private` in `Product`, which means only code written inside `Product` can use it. `SmartPhone` does not get access, and PHP treats `$this->sku` there as a property that does not exist. I tried it with a temporary method in `SmartPhone` that printed both:

```
name = Galaxy A15

Warning: Undefined property: SmartPhone::$sku in SmartPhone.php on line 29
sku  =
```

The name printed, but the SKU was empty with a warning. The correct way for a subclass to get the SKU is the public method `$this->getSku()`.

### Trying to override `getSku()` in FoodItem

I temporarily added this method to `FoodItem`:

```php
public function getSku(): string
{
    return 'my-own-sku';
}
```

PHP stopped before running anything and gave this error (file path shortened):

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 40
```

`getSku()` is declared `final` in `Product`, and `final` means no subclass may replace the method. PHP checks this when the class is loaded, so it is a fatal error and not something the program can catch. It makes sense for a SKU: it is the product's identity, and the shop's stock records rely on every product type returning it the same way. I removed the test method afterwards, so the submitted `FoodItem.php` does not contain it.

---

## Question 3: Polymorphism (Checkout Payment Methods)

Files: `Network.php`, `PaymentMethod.php`, `MobileMoney.php`, `CardPayment.php`, `CashPayment.php`, `BankTransfer.php`, `checkout.php` and `index.php`.

### Output

```
=== 1. One of each payment method, same checkout() call, GHS 200 ===
Amount: GHS 200.00 | Method: Mobile Money (MTN 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

=== 2. Total of all the fees ===
Total fees for GHS 200.00: GHS 10.50

=== 3. The Network enum ===
MTN = MTN
Telecel = Telecel
AirtelTigo = AirtelTigo
Network::from('Telecel') -> Telecel
Network::tryFrom('Vodafone') -> NULL
Amount: GHS 50.00 | Method: Mobile Money (AirtelTigo 0261234567) | Fee: GHS 0.50 | Total: GHS 50.50

=== 4. Invalid mobile money numbers are rejected ===
'024123456' rejected: Phone number must be 10 digits starting with 0.
'02412345678' rejected: Phone number must be 10 digits starting with 0.
'1241234567' rejected: Phone number must be 10 digits starting with 0.
'02412345ab' rejected: Phone number must be 10 digits starting with 0.
'+233241234567' rejected: Phone number must be 10 digits starting with 0.
'' rejected: Phone number must be 10 digits starting with 0.
```

### How `checkout()` gives different results with the same code

`checkout()` only knows about the `PaymentMethod` interface. It calls `getName()` and `getFee($amount)` on whatever object it receives. PHP decides at run time which class's version of those methods to run, based on the real object (this is called dynamic dispatch). A `MobileMoney` object returns a 1% fee, a `CardPayment` returns 2.5%, `CashPayment` returns 0 and `BankTransfer` returns a flat GHS 3.50. The function never asks which type it has, and the object itself provides the difference.

To support a new payment type such as a gift voucher, I would only **add** one new class, `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`. I would **not** need to change `checkout()`, the `PaymentMethod` interface, or any of the four existing classes. A `GiftVoucher` object can be passed to `checkout()` straight away.

---

## Question 4: Abstraction (Report Exporters)

Files: `Exportable.php`, `Timestampable.php`, `ReportExporter.php`, `CsvExporter.php`, `MarkdownExporter.php`, `saveReport.php` and `index.php`. The generated files are in `output/`.

Notes on my choices: `export([])` throws an `InvalidArgumentException`, because the header is built from the first row and an empty list has no first row. `saveReport()` only accepts base names made of letters, digits, `_` and `-`, so a name like `../evil` cannot write outside the output folder. `MarkdownExporter` overrides `formatFooter()` to put a blank line before it, otherwise Markdown would treat the footer as one more table row.

### Output

```
=== 1. CSV export (note the quoted names with a comma and with quotes) ===
Student ID,Name,Lab 1,Lab 2,Lab 3
22000001,Ama Mensah,18,17.5,19
22000002,"Boateng, Kofi",15,16,14.5
22000003,Esi Owusu,20,18,17
22000004,"Yaw ""KY"" Darko",12,14.5,16
4 records. Generated on 2026-12-14

=== 2. Markdown export ===
# DCIT 201 Lab Scores

| Student ID | Name | Lab 1 | Lab 2 | Lab 3 |
| --- | --- | --- | --- | --- |
| 22000001 | Ama Mensah | 18 | 17.5 | 19 |
| 22000002 | Boateng, Kofi | 15 | 16 | 14.5 |
| 22000003 | Esi Owusu | 20 | 18 | 17 |
| 22000004 | Yaw "KY" Darko | 12 | 14.5 | 16 |

_4 records. Generated on 2026-12-14_

=== 3. Saving both reports ===
Saved: output/lab_scores.csv
Saved: output/lab_scores.md

=== 4. Both exporters are Exportable and ReportExporter ===
CsvExporter: Exportable=true, ReportExporter=true, extension=csv, stamp="Generated on 2026-12-14"
MarkdownExporter: Exportable=true, ReportExporter=true, extension=md, stamp="Generated on 2026-12-14"

=== 5. Things that must fail ===
new ReportExporter(...) failed: Cannot instantiate abstract class ReportExporter
export([]) rejected: There are no rows to export.
saveReport(..., '../evil') rejected: Base name may only contain letters, digits, _ and -.
```

### Why `export()` is final and `formatHeader()` and `formatRow()` are abstract

`export()` holds the steps that must be the same for every format: header first, then one line per row, then the footer. Making it `final` means no subclass can change that order or skip a step, so every exporter produces a complete report. `formatHeader()` and `formatRow()` are the only parts that differ between CSV and Markdown, so the parent cannot write them. Making them `abstract` forces each subclass to provide its own version, and PHP will not let me create an exporter that forgets one. This is the template method pattern: the parent fixes the recipe and the children fill in the details.

### Interface, abstract class and trait

- **Interface (`Exportable`)** is a promise about what an exporter can do: `export()` and `getFileExtension()`. It has no code. `saveReport()` asks only for an `Exportable`, so it works with any class that keeps the promise, even one that does not extend `ReportExporter`.
- **Abstract class (`ReportExporter`)** is a half-finished class. It holds the shared code (the title, the date, the footer and the fixed `export()` recipe) and leaves gaps (`formatHeader()`, `formatRow()`) for subclasses. It cannot be instantiated, as shown above.
- **Trait (`Timestampable`)** is a piece of reusable code that can be copied into any class with `use`. It gives `stamp()` to `ReportExporter` without making the timestamp part of the inheritance chain. A class can use many traits but extend only one class.

---

## Use of AI tools
I did not use AI tools to write the code for this assignment. All PHP classes, test scripts, and README explanations were written by me.