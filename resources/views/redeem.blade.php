<!DOCTYPE html>
<html>
<head>
    <title>Redeem Code</title>
</head>
<body style="text-align:center; margin-top:100px;">

    <h2>Enter Your Secret Code 💌</h2>

    <form method="POST" action="/redeem">
        @csrf
        <input type="text" name="short_code" placeholder="Enter Code">
        <button type="submit">Redeem</button>
    </form>

</body>
</html>
