
<?php

// ==========================================
// LAB 1: STUDENT CLASS
// ==========================================

echo "<h2>LAB 1: Student Class</h2>";

class Student {
    public $id;
    public $name;
    public $email;

    public function __construct($id, $name, $email) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    public function introduce() {
        echo "Hello, my name is $this->name. My ID is $this->id.<br>";
    }

    public function getEmail() {
        return $this->email;
    }
}

$s1 = new Student(1, "Ahmad", "ahmad@gmail.com");
$s2 = new Student(2, "Ali", "ali@gmail.com");
$s3 = new Student(3, "Sara", "sara@gmail.com");

$s1->introduce();
echo $s1->getEmail() . "<br>";

$s2->introduce();
echo $s2->getEmail() . "<br>";

$s3->introduce();
echo $s3->getEmail() . "<br>";


// ==========================================
// LAB 2: BANK ACCOUNT (ENCAPSULATION)
// ==========================================

echo "<hr><h2>LAB 2: Bank Account</h2>";

class BankAccount {
    private $balance;

    public function __construct($balance = 0) {
        $this->balance = max(0, $balance);
    }

    public function deposit($amount) {
        if ($amount <= 0) {
            echo "Invalid deposit!<br>";
            return;
        }

        $this->balance += $amount;
        echo "Deposited: $amount<br>";
    }

    public function withdraw($amount) {
        if ($amount <= 0 || $amount > $this->balance) {
            echo "Invalid withdrawal!<br>";
            return;
        }

        $this->balance -= $amount;
        echo "Withdrawn: $amount<br>";
    }

    public function getBalance() {
        return $this->balance;
    }
}

$account = new BankAccount(1000);

$account->deposit(500);
$account->withdraw(200);
$account->withdraw(2000);

echo "Current Balance: " . $account->getBalance();


// ==========================================
// LAB 3: INHERITANCE
// ==========================================

echo "<hr><h2>LAB 3: Inheritance</h2>";

class Person {
    protected $name;
    protected $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce() {
        echo "Name: $this->name<br>";
        echo "Age: $this->age<br>";
    }

    public function role() {
        echo "I am a person.<br>";
    }
}

class StudentPerson extends Person {
    private $studentId;

    public function __construct($name, $age, $studentId) {
        parent::__construct($name, $age);
        $this->studentId = $studentId;
    }

    public function role() {
        parent::introduce();
        echo "I am a student.<br>";
        echo "Student ID: $this->studentId<br>";
    }
}

class Teacher extends Person {
    private $subject;

    public function __construct($name, $age, $subject) {
        parent::__construct($name, $age);
        $this->subject = $subject;
    }

    public function role() {
        parent::introduce();
        echo "I am a teacher.<br>";
        echo "Subject: $this->subject<br>";
    }
}

$student = new StudentPerson("Ahmad", 20, 101);
$teacher = new Teacher("Mr. Ali", 35, "PHP");

$student->role();

echo "<br>";

$teacher->role();


// ==========================================
// LAB 4: ABSTRACT CLASS (PAYMENT)
// ==========================================

echo "<hr><h2>LAB 4: Abstract Payment</h2>";

abstract class Payment {
    abstract public function pay(float $amount);
}

class CashPayment extends Payment {
    public function pay(float $amount) {
        echo "Paid $$amount using Cash.<br>";
    }
}

class CardPayment extends Payment {
    public function pay(float $amount) {
        echo "Paid $$amount using Card.<br>";
    }
}

$cash = new CashPayment();
$card = new CardPayment();

$cash->pay(100);
$card->pay(250);


// ==========================================
// LAB 5: INTERFACE AND POLYMORPHISM
// ==========================================

echo "<hr><h2>LAB 5: Notifier and Polymorphism</h2>";

interface Notifier {
    public function send(string $message);
}

class EmailNotifier implements Notifier {
    public function send(string $message) {
        echo "Email: $message<br>";
    }
}

class SmsNotifier implements Notifier {
    public function send(string $message) {
        echo "SMS: $message<br>";
    }
}

function notifyUser(Notifier $notifier) {
    $notifier->send("Registration Successful!");
}

$email = new EmailNotifier();
$sms = new SmsNotifier();

notifyUser($email);
notifyUser($sms);


// ==========================================
// LAB 6: PRODUCT CLASS
// ==========================================

echo "<hr><h2>LAB 6: Product Class</h2>";

class Product {
    private string $name;
    private float $price;
    private int $stock;

    public function __construct(string $name, float $price, int $stock) {
        if ($price < 0 || $stock < 0) {
            throw new InvalidArgumentException("Invalid product data.");
        }

        $this->name = $name;
        $this->price = $price;
        $this->stock = $stock;
    }

    public function increaseStock(int $quantity): void {
        if ($quantity <= 0) {
            echo "Invalid quantity!<br>";
            return;
        }

        $this->stock += $quantity;
    }

    public function decreaseStock(int $quantity): void {
        if ($quantity <= 0 || $quantity > $this->stock) {
            echo "Invalid stock reduction!<br>";
            return;
        }

        $this->stock -= $quantity;
    }

    public function getInventoryValue(): float {
        return $this->price * $this->stock;
    }

    public function display(): void {
        echo "Product: $this->name<br>";
        echo "Price: $this->price<br>";
        echo "Stock: $this->stock<br>";
        echo "Inventory Value: " . $this->getInventoryValue() . "<br>";
    }
}

$product = new Product("Laptop", 800.0, 10);

$product->increaseStock(5);
$product->decreaseStock(3);

$product->display();


// ==========================================
// LAB 7: TRAIT AND REUSABILITY
// ==========================================

echo "<hr><h2>LAB 7: Logger Trait</h2>";

trait Logger {
    public function log(string $message): void {
        echo "LOG: $message<br>";
    }
}

class StudentLogger {
    use Logger;

    public function register() {
        echo "Student registered.<br>";
        $this->log("Student registration completed.");
    }
}

class TeacherLogger {
    use Logger;

    public function teach() {
        echo "Teacher is teaching.<br>";
        $this->log("Teacher started teaching.");
    }
}

$studentLogger = new StudentLogger();
$teacherLogger = new TeacherLogger();

$studentLogger->register();

echo "<br>";

$teacherLogger->teach();


// ==========================================
// LAB 8: HTML STUDENT REGISTRATION FORM
// ==========================================

echo "<hr><h2>LAB 8: Student Registration Form</h2>";

class RegistrationStudent {
    private string $name;
    private string $email;
    private int $age;

    public function __construct(string $name, string $email, int $age) {
        $this->name = $name;
        $this->email = $email;
        $this->age = $age;
    }

    public function introduce(): string {
        return "Name: " . htmlspecialchars($this->name) .
               "<br>Email: " . htmlspecialchars($this->email) .
               "<br>Age: " . $this->age;
    }

    public function getEmail(): string {
        return htmlspecialchars($this->email);
    }
}

$registeredStudent = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $age = $_POST["age"] ?? "";

    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        filter_var($age, FILTER_VALIDATE_INT) === false ||
        (int)$age <= 0
    ) {
        $error = "Please enter valid information!";
    } else {
        $registeredStudent = new RegistrationStudent(
            $name,
            $email,
            (int)$age
        );
    }
}

?>

<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" required>

    <br><br>

    <label>Email:</label>
    <input type="email" name="email" required>

    <br><br>

    <label>Age:</label>
    <input type="number" name="age" min="1" required>

    <br><br>

    <button type="submit">Register</button>
</form>

<?php

if ($error !== "") {
    echo "<p style='color:red'>" . htmlspecialchars($error) . "</p>";
}

if ($registeredStudent !== null) {
    echo "<h3>Registration Successful!</h3>";
    echo $registeredStudent->introduce();
    echo "<br>Email: " . $registeredStudent->getEmail();
}

?>
</body>
</html>
