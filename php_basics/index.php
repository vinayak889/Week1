<?php
// Week 3 Day 1 - PHP Fundamentals

// Variables
$name = "Vinayak";
$age = 21;
$course = "Information Science and Engineering";

// Array
$skills = ["HTML", "CSS", "JavaScript", "PHP"];

// Function
function greetUser($name)
{
    return "Welcome, " . htmlspecialchars($name) . "!";
}

// Start session
session_start();
$_SESSION["username"] = $name;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Week 3 Day 1 PHP Fundamentals">
    <title>PHP Fundamentals</title>
</head>

<body>

    <header>
        <h1>PHP Fundamentals</h1>
    </header>

    <main>

        <section>
            <h2>PHP Variables</h2>

            <p>Name: <?php echo htmlspecialchars($name); ?></p>
            <p>Age: <?php echo $age; ?></p>
            <p>Course: <?php echo htmlspecialchars($course); ?></p>

            <p><?php echo greetUser($name); ?></p>
        </section>

        <section>
            <h2>PHP Array and Loop</h2>

            <ul>
                <?php foreach ($skills as $skill): ?>
                    <li><?php echo htmlspecialchars($skill); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2>Conditional Statement</h2>

            <?php if ($age >= 18): ?>
                <p>You are eligible as an adult user.</p>
            <?php else: ?>
                <p>You are a minor user.</p>
            <?php endif; ?>
        </section>

        <section>
            <h2>User Form</h2>

            <form method="POST">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>

                <br><br>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <br><br>

                <button type="submit">Submit</button>
            </form>
        </section>

        <section>
            <h2>Session</h2>

            <p>
                Current session user:
                <?php echo htmlspecialchars($_SESSION["username"]); ?>
            </p>
        </section>

    </main>

    <footer>
        <p>&copy; 2026 PHP Fundamentals</p>
    </footer>

</body>
</html>