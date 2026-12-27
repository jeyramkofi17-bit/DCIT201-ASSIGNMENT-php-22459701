# DCIT201-ASSIGNMENT-php-22459701
## https://github.com/jeyramkofi17-bit/DCIT201-ASSIGNMENT-php-22459701.git
### GEK-ADADZI JEFF EYRAM KOFI - 22459701
#### // OUTPUT FOR QUESTION 1
<h2>Student Academic Record</h2>Student ID: 22459701<br>Student Name: Henry Ofosu Hene<br><br><h3>Adding Scores</h3>bool(true)
<br>bool(true)
<br>bool(true)
<br><h3>Testing Invalid Scores</h3>Score above 100: bool(false)
<br>Duplicate course: bool(false)
<br>Badly formatted course code: bool(false)
<br><h3>Academic Performance</h3>Number of Courses: 3<br>Average Score: 76<br><br><h3>Course Grades</h3>DCIT 201: A<br>DCIT 202: B+<br>DCIT 203: C+<br>DCIT 204: N/A<br><h3>Testing Encapsulation</h3>Empty name rejected: Name cannot be empty.<br>Private scores protected: Cannot access private property StudentRecord::$scores<br>Student ID protected: Cannot modify readonly property StudentRecord::$studentId<br>

####  How to run question 1.
php index.php

### output for question 2
<h2>Product Summaries</h2>Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-15<br>Fresh Milk 1L (FD-002) - GHS 35.00 | Expiry Date: 2027-06-30<br>Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months<br>Samsung Galaxy (SP-001) - GHS 6,000.00 | Warranty: 12 months | Storage: 256GB<br><h2>Food Expiry Checks</h2>Jasmine Rice expired: bool(true)
<br>Fresh Milk expired: bool(false)
<h2>Smartphone Discount</h2>After 10% discount:<br>Samsung Galaxy (SP-001) - GHS 5,400.00 | Warranty: 12 months | Storage: 256GB<br><h2>Inheritance Tests</h2>Is SmartPhone an instance of Product? bool(true)
<br>SmartPhone's direct parent class: ElectronicItem<br>Is SmartPhone a subclass of Product? bool(true)

#### code to run q2
php index.php

### output to q3
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00</pre><pre>Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00</pre><pre>Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00</pre><pre>Payment Method: GCB Bank Transfer
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50</pre><h2>Total Payment Fees</h2>GHS 10.50<h2>Invalid Mobile Money Test</h2>Invalid phone number rejected: Phone number must be 10 digits starting with 0.

### code to run q3
php index.php

## output for Question 4
<h2>CSV Report</h2><pre>Student,Course,Score
&quot;Henry&quot;,&quot;Physics&quot;,&quot;85&quot;
&quot;Ama&quot;,&quot;Chemistry&quot;,&quot;90&quot;
&quot;John&quot;,&quot;Mathematics&quot;,&quot;78&quot;

3 records
Generated on 2026-12-27</pre><h2>Markdown Report</h2><pre># Lab Scores Report

| Student | Course | Score |
| --- | --- | --- |
| Henry | Physics | 85 |
| Ama | Chemistry | 90 |
| John | Mathematics | 78 |

**3 records**

Generated on 2026-12-27</pre><h2>Saved Reports</h2>output/lab_scores_csv.csv<br>output/lab_scores_markdown.md<br><h2>Abstract Class Test</h2>ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter
## how to run question 4
php index.php.



### Difference Between Private and Readonly

private and readonly are used for different purposes in PHP.

-- **Private:** Restricts access to a property from outside its class. It can only be accessed or modified through methods defined inside the class.
-- **Readonly:** Allows a property to be assigned only once. After its initial assignment, its value cannot be changed.

### Why $studentId is Public and Readonly

The $studentId property is public so that it can be accessed directly from outside the class. It is also readonly because a student's ID should remain constant after the object is created. This allows users to view the ID but prevents them from changing it.

### Why $scores Is Private

The $scores property is private because scores should not be accessed or modified directly from outside the class. Instead, methods such as addScore()and getScore() control how scores are added and retrieved. This protects the academic records from unauthorized or invalid changes.

### Why SmartPhone Can Access $this->name but Not $this->sku

The $name property is declared as protected in the Product class. Protected properties can be accessed inside the class and its subclasses. Since SmartPhone inherits from ElectronicItem, which inherits from Product, it can access $this->name.

However, $sku is declared as private in Product. Private properties can only be accessed directly within the class where they are declared. Therefore, SmartPhone cannot directly access $this->sku.

To access the SKU from a subclass, we use the public getSku() method inherited from Product.

### Testing Method Overriding in FoodItem

I attempted to override getSku() inside the FoodItem class:

public function getSku(): string
{
    return "Food SKU";
}


**Expected PHP error:**

Fatal error: Cannot override final method Product::getSku()


### Explanation

The getSku() method was declared with the final keyword in the Product class.

In PHP, a final method cannot be overridden by any subclass. This prevents child classes such as FoodItem, ElectronicItem, and SmartPhone from changing how the SKU is retrieved.

This ensures that all product types use the same getSku() implementation defined in the parent class.


### How Polymorphism Works in checkout()

The checkout() function produces different results for each payment object even though its code never changes. This is possible because all four payment classes implement the PaymentMetho` interface.

Each class provides its own implementation of getName() and getFee(). When an object is passed to checkout(), PHP automatically calls the methods belonging to that particular object.

For example:
- Mobile Money calculates a 1% fee.
- Card Payment calculates a 2.5% fee.
- Cash Payment charges no fee.
- Bank Transfer charges a flat GHS 3.50.

This is an example of polymorphism because different objects respond to the same method calls in their own ways.

### Supporting a New Payment Type (Gift Voucher)

To support a new payment type such as a Gift Voucher, I would need to:

1. Create a new GiftVoucher class.
2. Make it implement the PaymentMethod interface.
3. Implement its own getName() and getFee() methods.
4. Add a GiftVoucher object to the payments array in index.php.

I would not need to:
- Change the existing checkout() function.
- Modify the existing payment classes.
- Change the PaymentMethod interface, provided the gift voucher can satisfy its existing methods.

This demonstrates the flexibility of polymorphism because new payment methods can be introduced without changing the existing checkout logic.



### 1. Why is export() final while formatHeader() and formatRow() are abstract?

The export() method is final because the overall export process should remain consistent for every report format. It ensures that the header is generated first, followed by the rows and finally the footer. Making it final prevents subclasses from overriding or changing this process.

On the other hand, formatHeader() and formatRow() are abstract because different exporters need different formatting. The CSV exporter separates values with commas, while the Markdown exporter uses headings and tables. Therefore, each subclass must provide its own implementation of these methods.

### 2. Compare the roles of the interface, abstract class and trait.

- **Interface (Exportable):** Defines the contract that every exporter must follow by requiring the export() and getFileExtension() methods. It ensures that different exporters provide the same essential functionality.

- **Abstract class (ReportExporter):** Provides the shared implementation of the export process. It handles the title, date, header, rows and footer while leaving format-specific methods to its subclasses.

- **Trait (Timestampable):** Provides reusable timestamp functionality through the stamp() method. It allows the report exporter to include the generation date without having to rewrite the same method.

  ###     THE USE OF AI
The instruction from the word description was given to an AI chatbot to seek clearer and deeper understand. The Chatbot was told not to directly give the answers of the question to me but to guide my decision making towards achieving what the questions demanded, the chat bot took the role of a senior developer and I a junior and if I didn't understand the way to solve the question I was open to ask for a more simpler explanation to the concept being tested in the question. A higher percentage of the work was done by me, and small percentage was only assisted by the AI chat bot.            
  
