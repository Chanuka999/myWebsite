<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Account</title>
    <style>
        /* General Body Styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #121214;
            color: #e4e6eb;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 90vh;
        }

        /* Container to align forms side-by-side */
        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
            width: 100%;
            max-width: 900px;
            margin-top: 20px;
        }

        /* Card styling for each section */
        .form-card {
            background-color: #1c1c1e;
            border: 1px solid #2c2c2e;
            border-radius: 12px;
            padding: 30px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            box-sizing: border-box;
        }

        /* Headings inside cards */
        h3 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 22px;
            font-weight: 600;
            color: #ffffff;
            border-bottom: 2px solid #2c2c2e;
            padding-bottom: 10px;
        }

        /* Specifying delete header color for visual cue */
        .delete-card h3 {
            border-bottom-color: #ff453a;
        }

        /* Form elements configuration */
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Input Fields Styling */
        input {
            background-color: #2c2c2e;
            color: #ffffff;
            border: 1px solid #3a3a3c;
            border-radius: 6px;
            padding: 12px 16px;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input::placeholder {
            color: #8e8e93;
        }

        input:focus {
            border-color: #0a84ff;
            box-shadow: 0 0 0 3px rgba(10, 132, 255, 0.15);
        }

        /* Buttons Styling */
        button {
            border: none;
            border-radius: 6px;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        /* Update Button Specifics */
        .btn-update {
            background-color: #0a84ff;
            color: #ffffff;
        }

        .btn-update:hover {
            background-color: #0071e3;
        }

        /* Delete Button Specifics */
        .btn-delete {
            background-color: #ff453a;
            color: #ffffff;
        }

        .btn-delete:hover {
            background-color: #ff3b30;
        }

        button:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="form-card">
            <h3>Change account</h3>
            <form action="includes/userupdate.inc.php" method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="pwd" placeholder="Password" required>
                <input type="text" name="email" placeholder="E-mail" required>
                <button class="btn-update">Update</button>
            </form>
        </div>

        <div class="form-card delete-card">
            <h3>Delete account</h3>
            <form action="includes/userdelete.inc.php" method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="pwd" placeholder="Password" required>
                <button class="btn-delete">Delete</button>
            </form>
        </div>

    </div>

</body>
</html>