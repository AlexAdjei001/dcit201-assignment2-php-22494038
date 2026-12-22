# PHP OOP Assignment

## Student Information

- **Name:** Alex Kwesi Adjei
- **Student ID:** 22494038
- **GitHub Repository:** [dcit201-assignment2-php-22494038](https://github.com/AlexAdjei001/dcit201-assignment2-php-22494038)

---

# Question 1: Encapsulation (Student Academic Record)

### How to Run

Run inside `q1-encapsulation`:

```bash
php index.php
```

**Requirement:** PHP 8.1 or later.

### Private vs Readonly

**Private**

Private controls who can access a property: only code inside the class can read or write it. It can still be changed by the class's own methods.

**Readonly**

Readonly controls how often a property can be written: it is set once and cannot be changed afterwards, not even by the class itself. It does not hide the value.

### Why `$studentId` Is Public Readonly

Other code needs to read the ID, and it must never change. Public allows reading without a getter, and readonly prevents any change.

### Why `$scores` Is Private

The array must change as courses are added, so it cannot be readonly. Making it private means outside code cannot touch it directly, so every score has to pass the checks in `addScore()`.

### Program Output

```text
Student: Ama Mensah (12345678)

Valid scores
DCIT 201 = 84: added
DCIT 203 = 79.5: added
MATH 223 = 62: added

Invalid scores
DCIT 205 = 105: rejected
DCIT 201 = 70: rejected
dcit201 = 70: rejected

Courses: 3
Average: 75.17

DCIT 201 grade: A
DCIT 203 grade: B+
MATH 223 grade: C
STAT 111 grade: N/A

Protection tests
Empty name: Name cannot be empty.
Outside access: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

---

# Question 2: Inheritance (Campus Shop Products)

### How to Run

Run inside `q2-inheritance`:

```bash
php index.php
```

### Why SmartPhone Can Use `$this->name` but Not `$this->sku`

`$name` is protected, so Product and every class that inherits from it can use it. That includes SmartPhone, through ElectronicItem.

`$sku` is private, so only code written inside Product can use it. The object still holds the value, but `$this->sku` in SmartPhone cannot see it: reading it gives an "Undefined property" warning. The subclass must call `getSku()`.

### Overriding `getSku()` in FoodItem

I added this to FoodItem:

```php
public function getSku(): string
{
    return "X";
}
```

PHP stopped with:

```text
PHP Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 24
```

`getSku()` is declared final in Product, so no subclass may redefine it. This guarantees every product reports its SKU the same way. PHP raises the error while declaring the class, so none of the test output appears. I removed the method afterwards.

### Program Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24-month warranty, 128 GB

Expiry check on 2026-12-22
FD-001: not expired
FD-002: expired

After 10% discount (GHS 1,800.00)
Galaxy A15 (PH-001) - GHS 1800.00, 24-month warranty, 128 GB

Phone instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

---

# Question 3: Polymorphism (Checkout Payment Methods)

### How to Run

Run inside `q3-polymorphism`:

```bash
php index.php
```

### How `checkout()` Gives Different Results

`checkout()` accepts any PaymentMethod and calls `getName()` and `getFee()` on it. Each class implements these methods in its own way, and PHP runs the version belonging to the object passed in at run time. So the function never needs to know which class it has.

### Adding a Gift Voucher

I would add a GiftVoucher class that implements PaymentMethod, with its own `getName()` and `getFee()`. To use it, index.php would include the file and create the object.

I would not change `checkout()`, the PaymentMethod interface or the four existing classes.

### Program Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

Rejected: Phone number must be 10 digits starting with 0.
```

---

# Question 4: Abstraction (Report Exporters)

### How to Run

Run inside `q4-abstraction`:

```bash
php index.php
```

The reports are saved in the `output/` folder.

### Why `export()` Is Final and the Format Methods Are Abstract

`export()` holds the steps every report shares: header, rows, footer. It is final so no subclass can skip or reorder them. `formatHeader()` and `formatRow()` are abstract because each format writes these differently, so every concrete subclass must supply its own.

### Interface, Abstract Class and Trait

**Interface – Exportable**

The interface Exportable is a contract. It says what an exporter can do but not how, so `saveReport()` accepts anything that follows it.

**Abstract Class – ReportExporter**

The abstract class ReportExporter is a partial implementation shared by related classes. It holds state and the common steps, and cannot be instantiated.

**Trait – Timestampable**

The trait Timestampable is reusable code that can be added to any class, even an unrelated one. It is not a type.

### Program Output

**CSV Output**

```text
ID,Name,Score
10000001,"Ama Mensah",84
10000002,"Kofi Boateng",71
10000003,"Efua Owusu",66
Records: 3. Generated on 2026-12-22

Saved to output/lab-scores.csv
```

**Markdown Output**

```markdown
# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 84 |
| 10000002 | Kofi Boateng | 71 |
| 10000003 | Efua Owusu | 66 |

Records: 3. Generated on 2026-12-22
```

```text
Saved to output/lab-scores.md

Cannot instantiate abstract class ReportExporter
```

---

# AI Declaration

I used Claude. It wrote the PHP code and the written answers for Questions 1 to 4, ran the code to test it, prepared this README and helped me with setup.