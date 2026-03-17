<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
            text-align: center;
        }
        h1 {
            color: #333;
        }
        p {
            font-size: 18px;
            margin-bottom: 30px;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #8EC5A5;
            border: none;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #7bb590;
        }
    </style>
</head>
<body>

    <h1>Welcome, {{ auth()->user()->name }}!</h1>
    <p>You are logged in as {{ auth()->user()->email }}</p>

    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>