<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exploring WordPress Customization</title>
</head>
<body>

    <h1>Exploring WordPress Customization</h1>

    <p>Aaron Bartlett</p>
    <p><?php echo date("F j, Y"); ?></p>

    <?php
        // --- PHP Requirements ---

        // Three different variable types
        $siteName = "My WordPress Site";   // string
        $pluginCount = 5;                  // integer
        $isCustomized = true;              // boolean

        // User-defined function using at least two variables
        function describeSite($name, $count) {
            return "The site '$name' currently has $count plugins installed.";
        }

        // Display results in an H2
        echo "<h2>" . describeSite($siteName, $pluginCount) . "</h2>";

        // Echo statement comparing JavaScript and PHP
        echo "<p>JavaScript runs in the browser and handles client-side interactions, while PHP runs on the server and generates dynamic page content.</p>";
    ?>

</body>
</html>
