<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit QR Mapping</title>
    <style>
        body {
            background-color: darkgrey;
            color: white;
            font-family: sans-serif;
        }
        input {
            width: 20%;
        }

        label {
            display: block;
            width: 15%;
        }
    </style>
</head>
<body>
<h3>Edit mapping</h3>
<form name="edit" method="post" action="https://y.pxl.be/qrm/storeqr.php">
    <label for="local_uri">Local url name</label>
    <input type="text" name="local_uri" readonly="readonly" value="<?php echo $local_uri; ?>"/> <br/>
    <br/>
    <input type="submit" name="submit" value="Save"/>
</form>
</body>
</html>