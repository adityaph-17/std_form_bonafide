<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>
    <div class="dashboard-container">
        <?php
        echo "<h1>WELCOME ADMIN</h1><h2>LOGIN SUCCESSFUL</h2>";
        ?>

        <div class="dashboard-actions">
            <form action="stdform.html" method="post">
                <label>Click The Button For Student Form:</label>
                <input type="submit" name="stform" value="STD Form">
            </form>

            <form action="bonafide.html" method="post">
                <label>Click The Button For Bonafide Generation:</label>
                <input type="submit" name="genbonaf" value="BONAFIDE">
            </form>
        </div>
    </div>
</body>

</html>