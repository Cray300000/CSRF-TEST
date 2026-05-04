<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CI4 Security Lab</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f4f4f4;
        }

        h2 {
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #218838;
        }

        .output-box {
            margin-top: 30px;
            padding: 15px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .output-box h4 {
            margin-top: 0;
            color: #555;
        }
    </style>
</head>
<body>

    <h2>🔐 CI4 Security Lab — CSRF & XSS Demo</h2>

    <form method="post" action="<?= base_url('/submit') ?>">
        

        <div class="form-group">
            <label for="user_input">Enter your name:</label>
            <input 
                type="text" 
                id="user_input" 
                name="user_input" 
                placeholder="Try typing: <b>John</b>"
            >
        </div>

        <button type="submit">Submit</button>
    </form>

    <?php if (isset($user_input)) : ?>
        <div class="output-box">
            <h4>✅ Output (XSS Safe):</h4>
            <p><?= ($user_input) ?></p>
        </div>
    <?php endif; ?>

</body>
</html>