<!DOCTYPE html>
<html>

<head>
    <title>Features</title>
    <style>
        body {
            font-family: Arial;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: rgb(240, 255, 240);
        }

        h1 {
            color: #333;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .nav {
            margin: 20px 0;
        }

        .nav a {
            margin-right: 15px;
            text-decoration: none;
            color: #007bff;
        }

        .nav a:hover {
            text-decoration: underline;
        }

        ul {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }

        li {
            margin: 10px 0;
            padding: 8px;
            background: white;
            border-left: 3px solid #28a745;
        }
    </style>
</head>

<body>
    <div class="nav">
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/features">Features</a>
        <a href="/team">Team</a>
    </div>

    <h1>Our Features</h1>
    <ul>
        @foreach ($features as $feature)
            <li>{{ $feature }}</li>
        @endforeach
    </ul>
</body>

</html>
