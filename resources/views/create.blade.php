<!DOCTYPE html>
<html>
<head>
    <title>Create Card</title>
</head>
<body style="text-align:center; margin-top:50px;">

    <h2>Create Your Card 💌</h2>

    <form method="POST" action="/store">
        @csrf

        <input type="text" name="sender_name" placeholder="Your Name"><br><br>
        <input type="text" name="receiver_name" placeholder="Receiver Name"><br><br>

        <textarea name="message" placeholder="Your Message"></textarea><br><br>

        <select name="theme">
            <option value="rose">Rose</option>
            <option value="chocolate">Chocolate</option>
        </select><br><br>

        <input type="text" name="location" placeholder="Location (optional)"><br><br>

        <button type="submit">Create</button>
    </form>

</body>
</html>
