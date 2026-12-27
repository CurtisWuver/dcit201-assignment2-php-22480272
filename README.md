# DCIT 201 - Assignment 2 (Object-Oriented Programming in PHP)

Name: Curtis Kafui Wuver
Student ID: 22480272
Repository: https://github.com/CurtisWuver/dcit201-assignment2-php-22480272

## How to run

Each question is in its own folder and runs on its own from the command line. Go into the folder and run:

```
php index.php      # q1-encapsulation
php index.php      # q2-inheritance
php index.php      # q3-polymorphism
php index.php      # q4-abstraction
```

Every PHP file starts with `declare(strict_types=1);`. I ran everything with PHP 8.3.6.

## Question 1: Encapsulation (Student Academic Record)

### Output

```
Student: Curtis Wuver (22480272)

Adding scores:
DCIT 201 = 78.5 -> true
DCIT 203 = 64 -> true
DCIT 205 = 90 -> true
DCIT 207 = 44 -> true
DCIT 209 = 55 -> true

Rejected:
DCIT 211 = 101 -> false
DCIT 201 again = 60 -> false
DCIT201 = 70 -> false
dcit 201 = 70 -> false
DCIT 2012 = 70 -> false

Course count: 5
Average: 66.3
Score for DCIT 205: 90

Grades:
DCIT 201: B+
DCIT 203: C
DCIT 205: A
DCIT 207: F
DCIT 209: D+
DCIT 999: N/A

setName trims: [Ama Mensah]

Empty name:
InvalidArgumentException: Name cannot be empty
Bad student ID:
InvalidArgumentException: Student ID must be exactly 8 digits
Reading scores from outside:
Error: Cannot access private property StudentRecord::$scores
Changing the student ID:
Error: Cannot modify readonly property StudentRecord::$studentId
```

### private and readonly

`private` controls who can touch the property, while `readonly` controls when it can be written. A private property can only be read or written from inside the class, but the class's own methods can change it as often as they like. A readonly property can be read from anywhere its visibility allows, but it can only be assigned once, and after the constructor finishes it cannot be written again.

`$studentId` is public and readonly because the ID is not secret and it identifies the record, so code outside the class should be able to read it directly (`$record->studentId`). Nothing should be able to change it, not even a method of StudentRecord, because the ID of a record does not change once the record exists. Readonly enforces that instead of just trusting the methods. `$scores` is private because the scores are the part that has rules. They can only go in through `addScore()`, which checks the course code format, the 0 to 100 range and duplicates. If `$scores` were public, any code could do `$record->scores["DCIT 201"] = 500` and skip all three checks, and the average and grades would be meaningless. It also cannot be readonly, because readonly only allows one assignment and scores are added one course at a time.

## Question 2: Inheritance (Campus Shop Products)

### Output

```
Products:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-03-15
Blue Band Spread (FD-002) - GHS 35.50 | Expires: 2026-11-30
HP DeskJet 2320 (EL-101) - GHS 950.00 | Warranty: 12 months
Samsung Galaxy A15 (EL-205) - GHS 2,150.00 | Warranty: 24 months | Storage: 128GB

Expiry check for 2026-12-27:
Jasmine Rice isExpired -> false
Blue Band Spread isExpired -> true

Phone before discount: Samsung Galaxy A15 (EL-205) - GHS 2,150.00 | Warranty: 24 months | Storage: 128GB
Phone after 10% discount (inherited from Product): Samsung Galaxy A15 (EL-205) - GHS 1,935.00 | Warranty: 24 months | Storage: 128GB
Rice after 50% discount (inherited from Product): Jasmine Rice 5kg (FD-001) - GHS 60.00 | Expires: 2027-03-15

SmartPhone is a Product: true
SmartPhone is an ElectronicItem: true
get_parent_class(phone): ElectronicItem
get_parent_class(ElectronicItem): Product
get_parent_class(FoodItem): Product
```

### Explain why SmartPhone can use `$this->name` but not `$this->sku`

`$name` is `protected` in Product, and protected members are available to subclasses, so class SmartPhone (and its parent ElectronicItem) can read and write `$this->name`. `$sku` is `private` in Product, so it exists only inside Product itself. A subclass does not inherit it and cannot reach `$this->sku`; the only way to read it is through the inherited `getSku()` method. That is why the summary string is built from `$this->name` and `getSku()` instead of from `$this->sku`.

### Overriding getSku() in FoodItem

I added this method to FoodItem:

```php
public function getSku(): string
{
    return "FD-" . $this->expiryDate;
}
```

php gives:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 20
```

`getSku()` is declared `final` in Product, and final on a method means no subclass is allowed to replace it. PHP stops before the class is used. The reason it is final is that the SKU is the shop's stock code and every product has to keep the same one; if a subclass could change what `getSku()` returns, code that identifies a product could get a made-up code, for example a food item reporting something that is not its stock code. Since the field is private, that final method is also the only way to reach it.

## Question 3: Polymorphism (Checkout Payment Methods)

### Output

```
Networks: MTN Telecel AirtelTigo 

Checkout for GHS 200.00:
Amount GHS 200.00 | Mobile Money (MTN 0241234567) | Fee GHS 2.00 | Total GHS 202.00
Amount GHS 200.00 | Card ending 1234 | Fee GHS 5.00 | Total GHS 205.00
Amount GHS 200.00 | Cash | Fee GHS 0.00 | Total GHS 200.00
Amount GHS 200.00 | Bank Transfer (GCB Bank) | Fee GHS 3.50 | Total GHS 203.50

Total fees: GHS 10.50

Invalid mobile money number:
InvalidArgumentException: Phone number must be 10 digits starting with 0
Invalid mobile money number not starting with 0:
InvalidArgumentException: Phone number must be 10 digits starting with 0
```

### How checkout() gives a different result for each object

`checkout()` only ever calls `$method->getFee($amount)` and `$method->getName()`. Its parameter type is the interface `PaymentMethod`, so that is all it knows about the argument. Which code actually runs is decided by the object that is passed in: MobileMoney runs its own `getFee()` with the 1% rate, CardPayment runs the 2.5% version, CashPayment returns 0.0 and BankTransfer returns 3.50. That is method overriding and it is resolved at run time, so the same two calls produce four different answers without `checkout()` changing or checking the type. There is no `if`, `switch` or `instanceof` in it.

To support a gift voucher I would add one new class, `GiftVoucher implements PaymentMethod`, with `getName()` returning something like "Gift Voucher" and `getFee()` returning 0.0 (or whatever fee it should have). I would not need to change `checkout()` at all, not the array loop, not the interface, and not the four existing classes. Any new class that implements the interface fits into the same call.

## Question 4: Abstraction (Report Exporters)

### Output

```
CSV export:
Student,Quiz 1,Quiz 2,Lab Score
Ama Mensah,18,15,40
Kofi Boateng,12,20,35
Yaw Owusu,9,8,28
Efua Asante,16,17,38
Records: 4 | Generated on 2026-12-27

Markdown export:
# DCIT 201 Lab Scores

| Student | Quiz 1 | Quiz 2 | Lab Score |
| --- | --- | --- | --- |
| Ama Mensah | 18 | 15 | 40 |
| Kofi Boateng | 12 | 20 | 35 |
| Yaw Owusu | 9 | 8 | 28 |
| Efua Asante | 16 | 17 | 38 |
Records: 4 | Generated on 2026-12-27

Files saved:
output/lab_scores.csv
output/lab_scores.md

Trying to create a ReportExporter directly:
Error: Cannot instantiate abstract class ReportExporter
```

### Why export() is final and formatHeader() and formatRow() are abstract

`export()` is final because the steps of building a report are the same for every exporter: take the column names from the keys of the first row, write the header, write one line per row, then write the footer. If a subclass could override `export()`, it could skip the footer or reorder the rows and the class would no longer guarantee the shared format. `formatHeader()` and `formatRow()` are abstract because ReportExporter cannot know how CSV or Markdown writes a line. CSV joins with commas, Markdown wraps cells in pipes and adds the title as a heading, so each subclass has to supply those two pieces and nothing else.

The three pieces play different roles. `Exportable` is the interface: it is the contract anything outside uses, and `saveReport()` only needs `export()` and `getFileExtension()` to save the file, so it does not care which exporter it gets. `ReportExporter` is the abstract class: it implements the contract once (the final `export()`, the footer, the title and the date) and leaves the two varying steps abstract, so CSV and Markdown share that code instead of both writing it. `Timestampable` is a trait: it is a small method (`stamp()`) that has nothing to do with the inheritance line, and it sits in a separate file so other classes that need the "Generated on ..." line can use it too. An interface says what a class can do, an abstract class gives shared code that can be extended, and a trait hands in a reusable method without being a parent.

## AI tools statement

An AI tool was used in doing this assignment. Google Gemini was used to help me understand certain concepts better, to proofread the code for errors I had missed, and to suggest ways of making the code more concise.
